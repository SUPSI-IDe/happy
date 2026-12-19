<?php
/**
 * Diario pubblicato (A02). Precedente e successivo seguono l'ordine dell'archivio, dentro i filtri
 * con cui si è arrivati (l'indirizzo li porta con sé).
 */
return function (Kirby\Cms\Page $page) {
	$diaries = $page->parent();
	$filtri = diariFiltriRichiesti($diaries);
	$elenco = diariFiltra(diariPubblicati($diaries), $filtri);
	if ($elenco->has($page) === false) {
		// Filtri che escludono questo diario (indirizzo vecchio o scritto a mano): si usa tutto l'archivio
		$filtri = ['profilo' => null, 'q' => '', 'corpo' => [], 'luogo' => [], 'strumento' => []];
		$elenco = diariPubblicati($diaries);
	}
	$query = diariQuery($filtri);

	return [
		'racconto'   => diariRacconto($page),
		'query'      => $query,
		'precedente' => $page->prev($elenco),
		'successivo' => $page->next($elenco),
		'archivio'   => $diaries,
		'racconta'   => $diaries->find('racconta'),
	];
};
