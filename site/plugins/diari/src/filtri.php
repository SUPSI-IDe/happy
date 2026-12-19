<?php
/**
 * Diaries · proposte dei filtri (corpo, luogo, strumento) all'arrivo di un diario.
 * 1. Dalle illustrazioni inserite: corpo-xx e luogo-xx sono già voci dei filtri.
 * 2. Dalle parole delle risposte, solo negli spazi che lo chiedono (campo «Proponi filtri» di ogni
 *    spazio del racconto), con il vocabolario di site/config/diari-parole.php.
 * Per ogni proposta si tiene la frase da cui viene, che il Panel mostra accanto alle spunte.
 */

use Kirby\Cms\Page;
use Kirby\Toolkit\Str;

function diariParole(): array
{
	static $parole = null;
	return $parole ??= require kirby()->root('config') . '/diari-parole.php';
}

/**
 * Le voci di un filtro: codice => nome. Corpo e luogo dagli slot con un nome (non «Da definire»),
 * strumento dall'elenco del vocabolario.
 */
function diariVoci(?Page $diaries, string $filtro): array
{
	if ($filtro === 'strumento') {
		return array_map(fn ($strumento) => $strumento[0], diariParole()['strumento']);
	}
	$voci = [];
	// Il filtro «luogo» prende le voci dal gruppo di slot «luoghi»
	$gruppo = ['corpo' => 'corpo', 'luogo' => 'luoghi'][$filtro] ?? $filtro;
	foreach ($diaries?->content()->get($gruppo)->toStructure() ?? [] as $slot) {
		$nome = trim($slot->nome()->value() ?? '');
		if ($nome !== '' && Str::startsWith(Str::lower($nome), 'da definire') === false) {
			$voci[$slot->codice()->value()] = $nome;
		}
	}
	return $voci;
}

/**
 * Le parole del nome di uno slot: «Braccio / gomito» → braccio, gomito
 */
function diariParoleDelNome(string $nome): array
{
	$nome = Str::lower(preg_replace('/\([^)]*\)/u', '', $nome));
	return array_filter(array_map('trim', preg_split('/[\/,]/u', $nome)));
}

/**
 * La frase di una risposta che contiene la posizione $dove, accorciata
 */
function diariFraseIntorno(string $testo, int $dove): string
{
	$inizio = 0;
	foreach (preg_split('/(?<=[.!?;\n])/u', $testo, -1, PREG_SPLIT_OFFSET_CAPTURE) as [$frase, $posizione]) {
		if ($dove >= $posizione && $dove < $posizione + strlen($frase)) {
			return Str::short(trim($frase), 160);
		}
		$inizio = $posizione;
	}
	return Str::short(trim(substr($testo, $inizio)), 160);
}

/**
 * Cerca le forme di una lista in un testo (già senza modi di dire). Restituisce la posizione
 * della prima trovata o null.
 */
function diariCerca(string $testo, array $forme): ?int
{
	foreach ($forme as $forma) {
		if (preg_match('/(?<![\p{L}\'’])' . preg_quote($forma, '/') . '(?![\p{L}])/u', $testo, $trovata, PREG_OFFSET_CAPTURE) === 1) {
			return $trovata[0][1];
		}
	}
	return null;
}

/**
 * Le proposte per un diario. $risposte: [[spazio, domanda, testo]], $elementi: [[spazio, tipo, codice]].
 * Restituisce ['corpo' => [codici], 'luogo' => [...], 'strumento' => [...], 'proposte' => [[filtro, voce, origine]]]
 */
function diariProposte(Page $racconto, Page $diaries, array $risposte, array $elementi): array
{
	$parole = diariParole();
	$voci = ['corpo' => diariVoci($diaries, 'corpo'), 'luogo' => diariVoci($diaries, 'luogo'), 'strumento' => diariVoci($diaries, 'strumento')];
	$esito = ['corpo' => [], 'luogo' => [], 'strumento' => [], 'proposte' => []];
	$aggiungi = function (string $filtro, string $codice, string $origine) use (&$esito, $voci) {
		if (isset($voci[$filtro][$codice]) === false || in_array($codice, $esito[$filtro], true)) {
			return;
		}
		$esito[$filtro][] = $codice;
		$esito['proposte'][] = ['filtro' => $filtro, 'voce' => $voci[$filtro][$codice], 'origine' => $origine];
	};

	// 1. Illustrazioni
	foreach ($elementi as $elemento) {
		foreach (['corpo', 'luogo'] as $filtro) {
			if (str_starts_with($elemento['codice'], $filtro . '-')) {
				$aggiungi($filtro, $elemento['codice'], 'Illustrazione «' . $voci[$filtro][$elemento['codice']] . '»');
			}
		}
	}

	// Per corpo e luogo: dalla voce del vocabolario allo slot che ha quella parola nel nome
	$slotPerVoce = [];
	foreach (['corpo', 'luogo'] as $filtro) {
		foreach ($voci[$filtro] as $codice => $nome) {
			foreach (diariParoleDelNome($nome) as $parola) {
				$slotPerVoce[$filtro][$parola] ??= $codice;
			}
		}
	}

	// 2. Parole, solo negli spazi che lo chiedono
	$filtriSpazio = [];
	foreach ($racconto->racconto()->toBlocks()->filterBy('type', 'spazio') as $blocco) {
		$filtriSpazio[$blocco->codice()->value()] = $blocco->filtri()->split();
	}
	$esclusi = array_map(fn ($modo) => '/(?<![\p{L}])' . preg_quote($modo, '/') . '(?![\p{L}])/u', $parole['esclusi']);

	foreach ($risposte as $risposta) {
		$filtri = $filtriSpazio[$risposta['spazio']] ?? [];
		if ($filtri === [] || $risposta['testo'] === '') {
			continue;
		}
		$originale = $risposta['testo'];
		// Minuscolo e senza modi di dire; la lunghezza resta uguale, così le posizioni valgono anche
		// nel testo originale
		$testo = mb_strtolower($originale);
		foreach ($esclusi as $modo) {
			$testo = preg_replace_callback($modo, fn ($m) => str_repeat(' ', strlen($m[0])), $testo);
		}
		foreach (['corpo', 'luogo'] as $filtro) {
			if (in_array($filtro, $filtri, true) === false) {
				continue;
			}
			foreach ($parole[$filtro] as $voce => $forme) {
				$codice = $slotPerVoce[$filtro][$voce] ?? null;
				if ($codice !== null && ($dove = diariCerca($testo, $forme)) !== null) {
					$aggiungi($filtro, $codice, '«' . diariFraseIntorno($originale, $dove) . '»');
				}
			}
		}
		if (in_array('strumento', $filtri, true)) {
			foreach ($parole['strumento'] as $codice => [$nome, $forme]) {
				if (($dove = diariCerca($testo, $forme)) !== null) {
					$aggiungi('strumento', $codice, '«' . diariFraseIntorno($originale, $dove) . '»');
				}
			}
		}
	}

	return $esito;
}
