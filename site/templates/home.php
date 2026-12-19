<?php
/**
 * Home: la hero (snippet hero) e poi le sezioni pubblicate e visibili (interruttore «Mostra», plugin
 * redazione), nell'ordine del pannello.
 * Ogni sezione si disegna con lo snippet del suo tipo (sezioni/ricerca, sezioni/team…);
 * se non esiste ancora, con quello generico sezioni/sezione.
 */
?>
<?php
// La sezione Diaries usa le card e il carattere del diario: diari.css serve solo se l'archivio è pubblicato
$css = $site->find('diaries') ? ['assets/css/diari.css'] : [];
?>
<?php snippet('layout', ['css' => $css], slots: true) ?>
	<?php snippet('hero') ?>

	<?php foreach ($page->children()->listed()->visibili() as $sezione): ?>
		<?php snippet(['sezioni/' . $sezione->intendedTemplate()->name(), 'sezioni/sezione'], ['sezione' => $sezione]) ?>
	<?php endforeach ?>
<?php endsnippet() ?>
