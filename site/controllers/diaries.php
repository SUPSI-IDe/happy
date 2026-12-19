<?php
/**
 * Archivio dei diari (A01): filtri dall'indirizzo, conteggi, ricerca, 8 diari alla volta.
 * «Mostra altri diari» è un link (?pagina=2 mostra i primi 16): funziona anche senza JavaScript.
 */
return function (Kirby\Cms\Page $page) {
	$tutti = diariPubblicati($page);
	$filtri = diariFiltriRichiesti($page);
	$trovati = diariFiltra($tutti, $filtri);
	$pagina = max(1, (int)get('pagina', 1));
	$mostrati = $trovati->limit($pagina * DIARI_PER_PAGINA);

	$conteggi = [];
	foreach (['corpo', 'luogo', 'strumento'] as $filtro) {
		$conteggi[$filtro] = diariConteggi($page, $tutti, $filtri, $filtro);
	}

	return [
		'tutti'    => $tutti,
		'filtri'   => $filtri,
		'trovati'  => $trovati,
		'mostrati' => $mostrati,
		'pagina'   => $pagina,
		'conteggi' => $conteggi,
		'racconti' => $page->find('racconta')?->children()->listed() ?? new Kirby\Cms\Pages([]),
		'racconta' => $page->find('racconta'),
	];
};
