<?php
/**
 * PR01, AC01 · Pagina di servizio (informativa sulla privacy, dichiarazione di accessibilità): titolo,
 * data dell'ultimo aggiornamento, introduzione e testo a sezioni (titoli di livello 2), in una colonna.
 * Fuori dalla navbar: il link è nel piè di pagina (Sito → Piè di pagina).
 */
snippet('layout', slots: true);
?>
	<article class="servizio contenitore">
		<h1 class="servizio-titolo"><?= $page->title()->esc() ?></h1>
		<?php if ($page->aggiornata()->isNotEmpty()): ?>
			<p class="servizio-data">Ultimo aggiornamento: <time datetime="<?= $page->aggiornata()->toDate('Y-m-d') ?>"><?= $page->aggiornata()->toDate('d.m.Y') ?></time></p>
		<?php endif ?>
		<?php if ($page->intro()->isNotEmpty()): ?>
			<p class="servizio-intro"><?= $page->intro()->esc() ?></p>
		<?php endif ?>
		<div class="servizio-testo">
			<?= $page->testo()->kirbytext() ?>
		</div>
	</article>
<?php endsnippet() ?>
