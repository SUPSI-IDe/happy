<?php
/**
 * Invio di un diario con JavaScript (POST su /diaries/racconta.json, da diari.js). Risponde con
 * {ok: true, html: la conferma D10} o {ok: false, errore: il messaggio da mostrare}. Le risposte restano
 * nella pagina di chi scrive finché il salvataggio non riesce.
 */
return function (Kirby\Cms\Page $page, Kirby\Cms\App $kirby) {
	if ($kirby->request()->is('POST') === false) {
		return ['risposta' => ['ok' => false, 'errore' => 'Richiesta non valida.'], 'stato' => 405];
	}
	$esito = diariSalva($page, $kirby->request()->body()->toArray());
	if ($esito['ok'] || $esito['spam']) {
		// Il diario è già salvato: anche se la conferma non si disegnasse, si risponde che è andato bene
		try {
			$html = snippet('diari/conferma', ['diario' => $esito['diario'] ?? null], true);
		} catch (Throwable $e) {
			error_log('Diaries: conferma non disegnata (' . $e->getMessage() . ')');
			$html = '<div class="conferma"><h1 class="conferma-titolo" tabindex="-1" data-conferma>' . esc($page->conferma_titolo()->value() ?? '') . '</h1></div>';
		}
		return ['risposta' => ['ok' => true, 'html' => $html], 'stato' => 200];
	}
	return ['risposta' => ['ok' => false, 'errore' => $esito['errore']], 'stato' => 200];
};
