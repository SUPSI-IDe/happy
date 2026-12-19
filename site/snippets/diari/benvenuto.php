<?php
/**
 * D01 · Benvenuto: si sceglie il profilo e si inizia. Con JavaScript è una finestra (<dialog>) sopra il
 * diario che non si chiude cliccando fuori né con Esc: si sceglie e si preme «Inizia il tuo diario».
 * Senza JavaScript sta sopra il foglio e il bottone ricarica la pagina con il profilo scelto (?inizia=1).
 * Uso: snippet('diari/benvenuto', ['racconti' => …, 'attivo' => …])
 */
?>
<dialog class="benvenuto" data-benvenuto aria-labelledby="benvenuto-titolo">
	<form class="benvenuto-form" method="get" action="<?= $page->url() ?>" data-benvenuto-form>
		<input type="hidden" name="inizia" value="1">
		<p class="diario-etichetta"><?= $page->benvenuto_etichetta()->esc() ?></p>
		<h2 class="benvenuto-titolo" id="benvenuto-titolo"><?= $page->benvenuto_titolo()->esc() ?></h2>
		<p><?= $page->benvenuto_testo()->esc() ?></p>
		<fieldset class="benvenuto-scelte">
			<legend><?= $page->benvenuto_domanda()->esc() ?></legend>
			<?php foreach ($racconti as $racconto): ?>
				<label class="scelta colore-<?= $racconto->colore()->esc('attr') ?>">
					<input type="radio" name="profilo" value="<?= $racconto->slug() ?>" data-colore="<?= $racconto->colore()->esc('attr') ?>" <?= $racconto->is($attivo) ? 'checked' : '' ?>>
					<span><?= $racconto->title()->esc() ?></span>
				</label>
			<?php endforeach ?>
		</fieldset>
		<button class="bottone bottone--pieno diario-bottone" type="submit"><?= $page->benvenuto_bottone()->esc() ?></button>
		<p class="benvenuto-nota"><?= $page->benvenuto_anonimo()->kirbytextinline() ?></p>
		<p class="benvenuto-nota"><?= $page->benvenuto_esplora()->esc() ?> <a href="<?= $site->url() ?>"><?= $page->benvenuto_esplora_link()->esc() ?></a></p>
	</form>
</dialog>
