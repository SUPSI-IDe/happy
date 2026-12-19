<?php
/**
 * Diaries · export CSV (/diaries/esporta.csv), solo per chi è collegato al pannello (Admin o Redazione).
 * Si genera al momento e non si salva da nessuna parte. Una riga per ogni risposta e per ogni
 * illustrazione (vedi docs/diaries.md, «Export»). Separatore «;» e BOM: si apre bene in Excel.
 */

use Kirby\Cms\Page;

function diariEsporta(): Kirby\Cms\Response
{
	$utente = kirby()->user();
	if ($utente === null || in_array($utente->role()->id(), ['admin', 'redazione'], true) === false) {
		return go(kirby()->url('panel') . '/login');
	}

	$diaries = diari();
	$righe = [['diario', 'stato', 'inviato', 'profilo', 'versione', 'spazio', 'domanda', 'tipo', 'codice', 'nome', 'ordine', 'testo']];

	if ($diaries !== null) {
		$nomi = [];
		foreach (['persone', 'luoghi', 'corpo'] as $gruppo) {
			foreach ($diaries->content()->get($gruppo)->toStructure() as $slot) {
				$nomi[$slot->codice()->value()] = $slot->nome()->value();
			}
		}

		$tutti = $diaries->childrenAndDrafts()->filter(fn (Page $p) => $p->intendedTemplate()->name() === 'diario')->sortBy('inviato', 'asc');
		foreach ($tutti as $diario) {
			$base = [
				$diario->slug(),
				$diario->isDraft() ? 'bozza' : 'pubblicato',
				$diario->inviato()->value(),
				$diario->profilo_nome(),
				$diario->versione()->value(),
			];
			$domande = [];
			foreach ($diario->risposte()->toStructure() as $risposta) {
				$domande[$risposta->spazio()->value()] = $risposta->domanda()->value();
				$righe[] = [...$base, $risposta->spazio()->value(), $risposta->domanda()->value(), 'testo', '', '', '', $risposta->testo()->value()];
			}
			foreach ($diario->elementi()->toStructure() as $elemento) {
				$spazio = $elemento->spazio()->value();
				$codice = $elemento->codice()->value();
				$righe[] = [...$base, $spazio, $domande[$spazio] ?? '', $elemento->tipo()->value(), $codice, $nomi[$codice] ?? '', $elemento->ordine()->value(), ''];
			}
		}
	}

	$uscita = fopen('php://temp', 'r+');
	fwrite($uscita, "\u{FEFF}");
	foreach ($righe as $riga) {
		// Un testo che inizia con = + - @ in Excel diventerebbe una formula: lo si apre come testo
		$riga = array_map(fn ($valore) => preg_match('/^[=+\-@\t\r]/', (string)$valore) ? "'" . $valore : (string)$valore, $riga);
		fputcsv($uscita, $riga, ';', '"', '');
	}
	rewind($uscita);
	$csv = stream_get_contents($uscita);
	fclose($uscita);

	return new Kirby\Cms\Response($csv, 'text/csv', 200, [
		'Content-Disposition' => 'attachment; filename="diari-' . date('Y-m-d') . '.csv"',
		'Cache-Control'       => 'no-store',
	]);
}
