<?php
/**
 * Compilazione dei Diaries (/diaries/racconta). Prepara i racconti e il profilo da mostrare.
 * ?profilo=genitore sceglie il profilo (nel benvenuto e nel foglio); ?inizia=1 arriva dal benvenuto
 * senza JavaScript e salta il benvenuto. Il salvataggio di un diario si aggiunge con l'invio (passo 3).
 */
return function (Kirby\Cms\Page $page) {
	$racconti = $page->children()->listed()->template('racconto');
	$richiesto = get('profilo');
	$attivo = ($richiesto ? $racconti->find($richiesto) : null) ?? $racconti->first();

	return [
		'racconti'  => $racconti,
		'attivo'    => $attivo,
		'benvenuto' => get('inizia') === null,
		'privacy'   => page('privacy') ?? site()->drafts()->find('privacy'),
	];
};
