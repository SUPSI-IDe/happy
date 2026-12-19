<?php
/**
 * Sezione Diaries della home (Figma «Stories - v8», H01 e H02): titolo e illustrazione a sinistra, testo,
 * «Racconta la tua storia» con la nota a destra; sotto, le ultime 3 card (1 o 2: fila centrata) e
 * «Leggi tutti i diari», oppure (nessun diario pubblicato) la riga dell'archivio vuoto.
 * Se la pagina Diaries è in bozza la sezione non compare: site()->find() non trova le bozze.
 */
$archivio = site()->find('diaries');
if ($archivio === null) {
	return;
}
$racconta = $archivio->find('racconta');
$ultimi = diariPubblicati($archivio)->limit(3);
$illustrazione = $sezione->illustrazione()->toFile();
?>
<?php snippet('sezione', ['sezione' => $sezione], slots: true) ?>
	<?php slot('laterale') ?>
		<?php if ($illustrazione): ?>
			<?php snippet('immagine', ['file' => $illustrazione, 'sizes' => '(min-width: 64rem) 34vw, 90vw', 'attr' => ['class' => 'diari-home-illustrazione']]) ?>
		<?php endif ?>
	<?php endslot() ?>
	<?php slot() ?>
		<?= $sezione->testo()->kirbytext() ?>
		<?php if ($racconta): ?>
			<p class="diari-home-racconta">
				<?php snippet('bottone', ['href' => $racconta->url()], slots: true) ?><?= $archivio->racconta_testo()->or('Racconta la tua storia')->esc() ?><?php endsnippet() ?>
				<?php if ($sezione->racconta_nota()->isNotEmpty()): ?>
					<span class="diari-home-nota"><?= $sezione->racconta_nota()->esc() ?></span>
				<?php endif ?>
			</p>
		<?php endif ?>
	<?php endslot() ?>
	<?php slot('sotto') ?>
		<?php if ($ultimi->isEmpty()): ?>
			<p class="diari-home-vuoto"><?= $archivio->vuoto_testo()->esc() ?></p>
		<?php else: ?>
			<ul class="diari-home-card">
				<?php foreach ($ultimi as $diario): ?>
					<li><?php snippet('diari/card', ['diario' => $diario]) ?></li>
				<?php endforeach ?>
			</ul>
			<p class="diari-home-tutti">
				<?php snippet('bottone', ['href' => $archivio->url(), 'variante' => 'contorno'], slots: true) ?><?= $sezione->tutti_testo()->or('Leggi tutti i diari')->esc() ?><?php endsnippet() ?>
			</p>
		<?php endif ?>
	<?php endslot() ?>
<?php endsnippet() ?>
