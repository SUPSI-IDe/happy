<?php
/**
 * Compilazione dei Diaries (/diaries/racconta). Prepara i racconti e il profilo da mostrare.
 * ?profilo=genitore sceglie il profilo (nel benvenuto e nel foglio); ?inizia=1 arriva dal benvenuto
 * senza JavaScript e salta il benvenuto.
 * Senza JavaScript il diario arriva qui con un POST: se si salva si mostra la conferma (D10), se no il
 * foglio con le risposte di nuovo al loro posto e un messaggio. Con JavaScript l'invio passa da
 * racconta.json (stessa logica, vedi controllers/racconta.json.php).
 */
return function (Kirby\Cms\Page $page, Kirby\Cms\App $kirby) {
	$racconti = $page->children()->listed()->template('racconto');
	$richiesto = get('profilo');
	$attivo = ($richiesto ? $racconti->find($richiesto) : null) ?? $racconti->first();
	$inviato = null;
	$errore = null;
	$valori = [];
	$gettone = null;

	if ($kirby->request()->is('POST')) {
		$dati = $kirby->request()->body()->toArray();
		$esito = diariSalva($page, $dati);
		if ($esito['ok']) {
			$inviato = $esito['diario'];
		} elseif ($esito['spam']) {
			// A un robot si risponde come se fosse andato tutto bene
			$inviato = false;
		} else {
			$errore = $esito['errore'];
			$valori = is_array($dati['risposte'] ?? null) ? $dati['risposte'] : [];
			// Chi corregge e rimanda subito non deve sembrare un robot: si tiene il gettone della prima pagina
			$gettone = diariGettoneValido((string)($dati['gettone'] ?? '')) ? $dati['gettone'] : null;
		}
		$attivo = $racconti->find((string)($dati['profilo'] ?? '')) ?? $attivo;
	}

	// Le illustrazioni attive, per gruppo; un gruppo senza illustrazioni attive non compare
	$diaries = $page->parent();
	$gruppi = [];
	foreach (['persone', 'luoghi', 'corpo'] as $gruppo) {
		$slot = $diaries?->slotAttivi($gruppo) ?? [];
		if ($slot !== []) {
			$gruppi[$gruppo] = ['titolo' => $page->content()->get('gruppo_' . $gruppo)->value(), 'slot' => $slot];
		}
	}

	return [
		'gruppi'    => $gruppi,
		'racconti'  => $racconti,
		'attivo'    => $attivo,
		'benvenuto' => get('inizia') === null && $kirby->request()->is('GET'),
		'inviato'   => $inviato,
		'errore'    => $errore,
		'valori'    => $valori,
		'gettone'   => $gettone ?? diariGettone(),
	];
};
