<?php
/**
 * Diaries · archivio (A01), diario pubblicato (A02), card (H02, A01). Vedi docs/diaries.md,
 * «Pubblicazione». Filtri e ricerca stanno nell'indirizzo (?profilo=…&corpo[]=…&q=…), così si
 * condividono e funzionano senza JavaScript.
 */

use Kirby\Cms\Page;
use Kirby\Cms\Pages;
use Kirby\Toolkit\Str;

const DIARI_PER_PAGINA = 8;
const DIARI_SOGLIA_FILTRO = 3; // un filtro compare se almeno 2 voci hanno almeno 3 diari

/**
 * I diari pubblicati, i più recenti prima (mese di pubblicazione, poi giorno d'invio)
 */
function diariPubblicati(?Page $diaries): Pages
{
	if ($diaries === null) {
		return new Pages([]);
	}
	return $diaries->children()->unlisted()->filter(fn (Page $p) => $p->intendedTemplate()->name() === 'diario')
		->sortBy('pubblicato', 'desc', 'inviato', 'desc');
}

/**
 * I filtri chiesti nell'indirizzo, solo con valori che esistono
 */
function diariFiltriRichiesti(?Page $diaries): array
{
	$profili = $diaries?->find('racconta')?->children()->listed()->pluck('slug') ?? [];
	$profilo = get('profilo');
	$filtri = [
		'profilo' => is_string($profilo) && in_array($profilo, $profili, true) ? $profilo : null,
		'q'       => is_string(get('q')) ? Str::short(trim(get('q')), 100, '') : '',
	];
	foreach (['corpo', 'luogo', 'strumento'] as $filtro) {
		$voci = diariVoci($diaries, $filtro);
		$scelte = get($filtro);
		$scelte = is_array($scelte) ? $scelte : (is_string($scelte) && $scelte !== '' ? [$scelte] : []);
		$filtri[$filtro] = array_values(array_filter($scelte, fn ($v) => is_string($v) && isset($voci[$v])));
	}
	return $filtri;
}

/**
 * Il testo in cui si cerca: risposte e frase per la card
 */
function diariTestoRicerca(Page $diario): string
{
	$testi = [$diario->frase_card()->value() ?? ''];
	foreach ($diario->risposte()->toStructure() as $risposta) {
		$testi[] = $risposta->testo()->value() ?? '';
	}
	return mb_strtolower(implode(' ', $testi));
}

/**
 * I diari che passano i filtri. Dentro un filtro le voci si sommano (collo o schiena), tra filtri
 * diversi devono valere tutti. $tranne: un filtro da ignorare (per contarne le voci)
 */
function diariFiltra(Pages $diari, array $filtri, ?string $tranne = null): Pages
{
	$parole = array_filter(preg_split('/\s+/u', mb_strtolower($filtri['q'] ?? '')));
	return $diari->filter(function (Page $diario) use ($filtri, $tranne, $parole) {
		if ($filtri['profilo'] && $diario->profilo()->value() !== $filtri['profilo']) {
			return false;
		}
		foreach (['corpo', 'luogo', 'strumento'] as $filtro) {
			if ($filtro === $tranne || $filtri[$filtro] === []) {
				continue;
			}
			if (array_intersect($filtri[$filtro], $diario->content()->get($filtro)->split()) === []) {
				return false;
			}
		}
		if ($parole !== []) {
			$testo = diariTestoRicerca($diario);
			foreach ($parole as $parola) {
				if (mb_strpos($testo, $parola) === false) {
					return false;
				}
			}
		}
		return true;
	});
}

/**
 * Le voci di un filtro con il numero di diari, solo quelle con almeno un diario, le più frequenti prima.
 * Il filtro si mostra solo se almeno 2 voci hanno almeno 3 diari (o se è già in uso).
 */
function diariConteggi(?Page $diaries, Pages $diari, array $filtri, string $filtro): array
{
	$voci = diariVoci($diaries, $filtro);
	$conteggi = [];
	foreach (diariFiltra($diari, $filtri, $filtro) as $diario) {
		foreach ($diario->content()->get($filtro)->split() as $voce) {
			if (isset($voci[$voce])) {
				$conteggi[$voce] = ($conteggi[$voce] ?? 0) + 1;
			}
		}
	}
	arsort($conteggi);
	$abbastanza = count(array_filter($conteggi, fn ($n) => $n >= DIARI_SOGLIA_FILTRO)) >= 2;
	return [
		'visibile' => $abbastanza || $filtri[$filtro] !== [],
		'voci'     => array_map(fn ($codice, $n) => ['codice' => $codice, 'nome' => $voci[$codice], 'numero' => $n], array_keys($conteggi), $conteggi),
	];
}

/**
 * L'indirizzo dei filtri attivi, con qualche valore cambiato (null toglie)
 */
function diariQuery(array $filtri, array $cambia = []): string
{
	$filtri = array_merge($filtri, $cambia);
	$parametri = array_filter([
		'profilo'   => $filtri['profilo'] ?? null,
		'corpo'     => $filtri['corpo'] ?? [],
		'luogo'     => $filtri['luogo'] ?? [],
		'strumento' => $filtri['strumento'] ?? [],
		'q'         => $filtri['q'] ?? '',
	], fn ($v) => $v !== null && $v !== '' && $v !== []);
	$query = http_build_query($parametri, '', '&', PHP_QUERY_RFC3986);
	// corpo%5B0%5D=… → corpo[]=… : più leggibile e uguale per PHP
	$query = preg_replace('/%5B\d+%5D=/', '[]=', $query);
	return $query === '' ? '' : '?' . $query;
}

/**
 * «dicembre 2026»: sul sito compare solo il mese della pubblicazione
 */
function diariMese(?string $data): string
{
	if (!$data || ($tempo = strtotime($data)) === false) {
		return '';
	}
	$mesi = ['gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];
	return $mesi[(int)date('n', $tempo) - 1] . ' ' . date('Y', $tempo);
}

/**
 * Il racconto (pagina del profilo) di un diario
 */
function diariRacconto(Page $diario): ?Page
{
	return $diario->parent()?->find('racconta')?->find($diario->profilo()->value());
}

/**
 * Il testo della card: la frase per la card, oppure il racconto dalla frase «La card parte da qui»
 * con le risposte al loro posto, tagliato a circa 160 caratteri senza spezzare le parole
 */
function diariAnteprima(Page $diario): string
{
	if ($diario->frase_card()->isNotEmpty()) {
		return Str::short(trim($diario->frase_card()->value()), 200);
	}
	$racconto = diariRacconto($diario);
	if ($racconto === null) {
		return '';
	}
	$contenuto = diariContenuto($diario);
	$blocchi = $racconto->racconto()->toBlocks();
	$partito = $blocchi->filterBy('type', 'frase')->filter(fn ($b) => $b->inizio_card()->toBool())->count() === 0;
	$pezzi = [];
	foreach ($blocchi as $blocco) {
		if ($blocco->type() === 'frase' && $blocco->inizio_card()->toBool()) {
			$partito = true;
		}
		if ($partito === false || $blocco->type() === 'acapo') {
			continue;
		}
		$pezzi[] = $blocco->type() === 'frase'
			? ($blocco->testo()->value() ?? '')
			: (($contenuto[$blocco->codice()->value()]['testo'] ?? '') ?: '…');
	}
	$testo = preg_replace('/\s+([,.;:!?…])/u', '$1', implode(' ', $pezzi));
	$testo = preg_replace('/\s+/u', ' ', trim($testo));
	// Uno spazio vuoto seguito da punteggiatura: «stavo…. mi trovavo» → «stavo… mi trovavo»
	$testo = preg_replace('/…[.,;:]/u', '…', $testo);
	if (mb_strlen($testo) <= 160) {
		return $testo;
	}
	$corto = mb_substr($testo, 0, 160);
	return rtrim(mb_substr($corto, 0, mb_strrpos($corto, ' ') ?: 160), ' ,;:.…') . '…';
}

/**
 * Le illustrazioni della card: le prime due inserite; senza, quella del profilo.
 * Ogni illustrazione: ['url' => …, 'nome' => …]
 */
function diariIllustrazioniCard(Page $diario): array
{
	$slot = diariSlot($diario->parent());
	$illustrazioni = [];
	foreach ($diario->elementi()->toStructure() as $elemento) {
		if ($s = $slot[$elemento->codice()->value()] ?? null) {
			$illustrazioni[] = ['url' => $s['immagine']->url(), 'nome' => $s['nome']];
		}
		if (count($illustrazioni) === 2) {
			break;
		}
	}
	if ($illustrazioni === [] && ($file = diariRacconto($diario)?->illustrazione()->toFile())) {
		$illustrazioni[] = ['url' => $file->url(), 'nome' => ''];
	}
	return $illustrazioni;
}

/**
 * Se il diario ha risposto allo spazio «Soluzione»
 */
function diariHaSoluzione(Page $diario): bool
{
	$racconto = diariRacconto($diario);
	if ($racconto === null) {
		return false;
	}
	$contenuto = diariContenuto($diario);
	foreach ($racconto->racconto()->toBlocks()->filterBy('type', 'spazio') as $blocco) {
		if ($blocco->soluzione()->toBool() && ($contenuto[$blocco->codice()->value()]['testo'] ?? '') !== '') {
			return true;
		}
	}
	return false;
}

/**
 * I nomi degli strumenti del diario, per «Musicista · violoncello»
 */
function diariStrumenti(Page $diario): array
{
	$voci = diariVoci(null, 'strumento');
	return array_values(array_filter(array_map(fn ($c) => isset($voci[$c]) ? Str::lower($voci[$c]) : null, $diario->strumento()->split())));
}
