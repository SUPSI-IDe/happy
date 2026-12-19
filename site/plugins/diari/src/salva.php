<?php
/**
 * Diaries · invio: dal modulo di un racconto a un diario in bozza (vedi docs/diaries.md, «Dati»).
 * Niente nome, email, IP, cookie: il diario contiene solo profilo, risposte, illustrazioni e date.
 * Anti-spam senza cookie: un campo che le persone non vedono (deve restare vuoto) e un gettone firmato
 * con l'ora della pagina (chi invia in meno di 3 secondi o dopo un giorno non è una persona o deve
 * ricaricare). Il segreto della firma si crea da solo sul server, fuori da Git.
 */

use Kirby\Cms\Page;
use Kirby\Data\Data;
use Kirby\Filesystem\F;

const DIARI_MAX_RISPOSTA = 3000;
const DIARI_MAX_ELEMENTI = 3;

function diariSegreto(): string
{
	$file = kirby()->root('config') . '/.diari-segreto';
	$segreto = F::exists($file) ? trim(F::read($file)) : '';
	if ($segreto === '') {
		$segreto = bin2hex(random_bytes(32));
		// Se il server non lascia scrivere, la firma usa un valore legato all'installazione: meno forte,
		// ma il diario si invia lo stesso
		if (@F::write($file, $segreto) === false) {
			$segreto = hash('sha256', kirby()->root('index') . php_uname());
		}
	}
	return $segreto;
}

function diariGettone(): string
{
	$ora = (string)time();
	return $ora . '.' . hash_hmac('sha256', $ora, diariSegreto());
}

function diariGettoneValido(string $gettone): bool
{
	[$ora, $firma] = array_pad(explode('.', $gettone, 2), 2, '');
	if (ctype_digit($ora) === false || hash_equals(hash_hmac('sha256', $ora, diariSegreto()), $firma) === false) {
		return false;
	}
	$eta = time() - (int)$ora;
	return $eta >= 3 && $eta <= 86400;
}

/**
 * Un testo scritto da una persona: senza caratteri di controllo, a capo normalizzati, spazi in fondo
 * tolti, al massimo DIARI_MAX_RISPOSTA caratteri.
 */
function diariPulisci(mixed $testo): string
{
	if (is_string($testo) === false) {
		return '';
	}
	$testo = str_replace(["\r\n", "\r"], "\n", $testo);
	$testo = preg_replace('/[^\P{C}\n]/u', '', $testo) ?? '';
	$testo = preg_replace('/[ \t]+/u', ' ', $testo) ?? '';
	$testo = preg_replace("/\n{3,}/", "\n\n", $testo) ?? '';
	return mb_substr(trim($testo), 0, DIARI_MAX_RISPOSTA);
}

/**
 * Gli spazi di un racconto, in ordine: codice => domanda.
 */
function diariSpazi(Page $racconto): array
{
	$spazi = [];
	foreach ($racconto->racconto()->toBlocks()->filterBy('type', 'spazio') as $blocco) {
		$spazi[$blocco->codice()->value()] = $blocco->domanda()->value() ?? '';
	}
	return $spazi;
}

/**
 * Tutti gli slot con un'immagine, attivi o no (un diario pubblicato mostra le sue illustrazioni anche se
 * nel frattempo uno slot è stato spento): codice => ['nome' => …, 'immagine' => File].
 */
function diariSlot(?Page $diaries): array
{
	$slot = [];
	foreach (['persone', 'luoghi', 'corpo'] as $gruppo) {
		foreach ($diaries?->content()->get($gruppo)->toStructure() ?? [] as $riga) {
			if ($immagine = $riga->immagine()->toFile()) {
				$slot[$riga->codice()->value()] = ['nome' => $riga->nome()->value() ?? '', 'immagine' => $immagine];
			}
		}
	}
	return $slot;
}

/**
 * I codici delle illustrazioni attive (con immagine), da tutti e tre i gruppi.
 */
function diariCodiciAttivi(Page $diaries): array
{
	$codici = [];
	foreach (['persone', 'luoghi', 'corpo'] as $gruppo) {
		foreach ($diaries->slotAttivi($gruppo) as $slot) {
			$codici[$slot['codice']] = $slot['nome'];
		}
	}
	return $codici;
}

/**
 * Salva un diario come bozza. $dati è il modulo inviato (profilo, risposte[codice], elementi in JSON,
 * gettone, sito). Restituisce ['ok' => true, 'diario' => Page] o ['ok' => false, 'errore' => testo,
 * 'spam' => bool]. Gli errori del server finiscono nel log di PHP, mai il contenuto del diario.
 */
function diariSalva(Page $racconta, array $dati): array
{
	$diaries = $racconta->parent();
	$errore = $racconta->errore()->or('Non siamo riusciti a salvare il tuo diario. Le tue risposte sono ancora qui: riprova tra qualche minuto.')->value();

	// Anti-spam: per un robot sembra andato tutto bene, ma non si salva niente
	if (($dati['sito'] ?? '') !== '' || diariGettoneValido((string)($dati['gettone'] ?? '')) === false) {
		return ['ok' => false, 'spam' => true, 'errore' => $errore];
	}

	$racconto = $racconta->children()->listed()->template('racconto')->find((string)($dati['profilo'] ?? ''));
	if ($racconto === null || $diaries === null) {
		return ['ok' => false, 'spam' => false, 'errore' => $errore];
	}

	$spazi = diariSpazi($racconto);
	$inviate = is_array($dati['risposte'] ?? null) ? $dati['risposte'] : [];
	$risposte = [];
	foreach ($spazi as $codice => $domanda) {
		$risposte[] = ['spazio' => $codice, 'domanda' => $domanda, 'testo' => diariPulisci($inviate[$codice] ?? '')];
	}

	// Illustrazioni: [{spazio, codice, fine}], solo codici attivi, al massimo 3 per spazio, nell'ordine
	// inviato; «fine» le mette dopo la risposta invece che prima
	$attivi = diariCodiciAttivi($diaries);
	$elementi = [];
	$perSpazio = [];
	$lista = json_decode((string)($dati['elementi'] ?? '[]'), true);
	foreach (is_array($lista) ? $lista : [] as $elemento) {
		$spazio = (string)($elemento['spazio'] ?? '');
		$codice = (string)($elemento['codice'] ?? '');
		if (isset($spazi[$spazio], $attivi[$codice]) === false || ($perSpazio[$spazio] ?? 0) >= DIARI_MAX_ELEMENTI) {
			continue;
		}
		$perSpazio[$spazio] = ($perSpazio[$spazio] ?? 0) + 1;
		$elementi[] = ['spazio' => $spazio, 'tipo' => 'illustrazione', 'codice' => $codice, 'ordine' => $perSpazio[$spazio], 'posizione' => ($elemento['fine'] ?? false) === true ? 'fine' : 'inizio'];
	}

	// Un diario del tutto vuoto non serve a nessuno: si chiede di scrivere almeno qualcosa
	$scritte = array_filter($risposte, fn ($r) => $r['testo'] !== '');
	if ($scritte === [] && $elementi === []) {
		return ['ok' => false, 'spam' => false, 'errore' => 'Il diario è vuoto: completa almeno uno spazio prima di condividerlo.'];
	}

	// Proposte dei filtri (vedi src/filtri.php): se qualcosa va storto il diario si salva lo stesso
	try {
		$proposte = diariProposte($racconto, $diaries, $risposte, $elementi);
	} catch (Throwable $e) {
		error_log('Diaries: proposte dei filtri non calcolate (' . $e->getMessage() . ')');
		$proposte = ['corpo' => [], 'luogo' => [], 'strumento' => [], 'proposte' => []];
	}

	try {
		$diario = kirby()->impersonate('kirby', function () use ($diaries, $racconto, $risposte, $elementi, $proposte) {
			// Un numero progressivo per profilo, senza niente di chi scrive: «Musicista #4», indirizzo
			// /diaries/musicista-4. Si riparte dal numero più alto già usato, anche da diari non pubblicati
			$numero = 1;
			foreach ($diaries->childrenAndDrafts()->filterBy('intendedTemplate', 'diario') as $altro) {
				if ($altro->profilo()->value() === $racconto->slug()) {
					$numero = max($numero, $altro->numero()->toInt() + 1);
				}
			}
			while ($diaries->findPageOrDraft($racconto->slug() . '-' . $numero) !== null) {
				$numero++;
			}

			return $diaries->createChild([
				'slug'     => $racconto->slug() . '-' . $numero,
				'template' => 'diario',
				'draft'    => true,
				'content'  => [
					'title'    => $racconto->title()->value() . ' #' . $numero,
					'numero'   => $numero,
					'profilo'  => $racconto->slug(),
					'inviato'  => date('Y-m-d'),
					'versione' => date('Y-m-d H:i', $racconto->modified()),
					'risposte' => Data::encode($risposte, 'yaml'),
					'elementi' => Data::encode($elementi, 'yaml'),
					'corpo'     => implode(', ', $proposte['corpo']),
					'luogo'     => implode(', ', $proposte['luogo']),
					'strumento' => implode(', ', $proposte['strumento']),
					'proposte'  => Data::encode($proposte['proposte'], 'yaml'),
				],
			]);
		});
		// Se il server non ha scritto davvero il file, per chi scrive il diario non è salvato
		if (F::exists($diario->root() . '/diario.txt') === false) {
			throw new Exception('file del diario mancante dopo il salvataggio');
		}
	} catch (Throwable $e) {
		error_log('Diaries: diario non salvato (' . get_class($e) . ': ' . $e->getMessage() . ')');
		return ['ok' => false, 'spam' => false, 'errore' => $errore];
	}

	return ['ok' => true, 'diario' => $diario];
}

/**
 * Le risposte e le illustrazioni di un diario salvato, per spazio:
 * codice => ['testo' => …, 'elementi' => [codici prima della risposta], 'fine' => [codici dopo]].
 */
function diariContenuto(Page $diario): array
{
	$contenuto = [];
	foreach ($diario->risposte()->toStructure() as $risposta) {
		$contenuto[$risposta->spazio()->value()] = ['testo' => $risposta->testo()->value() ?? '', 'elementi' => [], 'fine' => []];
	}
	foreach ($diario->elementi()->toStructure() as $elemento) {
		$spazio = $elemento->spazio()->value();
		$contenuto[$spazio] ??= ['testo' => '', 'elementi' => [], 'fine' => []];
		$dove = $elemento->posizione()->value() === 'fine' ? 'fine' : 'elementi';
		$contenuto[$spazio][$dove][] = $elemento->codice()->value();
	}
	return $contenuto;
}
