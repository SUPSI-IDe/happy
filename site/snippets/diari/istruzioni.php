<?php
/**
 * D02 · Le istruzioni: quattro fumetti numerati sopra il diario, che compaiono uno alla volta vicino a
 * ciò che spiegano (1 profilo, 2 illustrazioni, 3 domande, 4 invio). Senza illustrazioni attive il
 * punto 2 non c'è. Si chiudono con «Ho capito, iniziamo», un clic ovunque o Esc; si riaprono da
 * «Rivedi le istruzioni». Posizioni e comparsa: assets/js/diari-istruzioni.js. Servono JavaScript.
 * Uso: snippet('diari/istruzioni', ['illustrazioni' => true|false])
 */
$punti = [
	['profilo', $page->istruzione_profilo()],
	['illustrazioni', $illustrazioni ? $page->istruzione_illustrazioni() : null],
	['domande', $page->istruzione_domande()],
	['invio', $page->istruzione_invio()],
];
$punti = array_values(array_filter($punti, fn ($punto) => $punto[1] !== null && $punto[1]->isNotEmpty()));
?>
<dialog class="istruzioni" data-istruzioni aria-labelledby="istruzioni-titolo">
	<h2 class="solo-screen-reader" id="istruzioni-titolo"><?= $page->istruzioni_mobile()->or('Istruzioni')->esc() ?></h2>
	<ol class="istruzioni-elenco">
		<?php foreach ($punti as $i => [$verso, $testo]): ?>
			<li class="istruzione" data-istruzione="<?= $verso ?>">
				<span class="istruzione-numero" aria-hidden="true"><?= $i + 1 ?></span>
				<?= $testo->esc() ?>
			</li>
		<?php endforeach ?>
	</ol>
	<div class="istruzioni-fine">
		<p class="istruzioni-nota" aria-hidden="true"><?= $page->istruzioni_chiudi()->esc() ?></p>
		<button class="istruzioni-bottone" type="button" data-istruzioni-chiudi><?= $page->istruzioni_bottone()->esc() ?></button>
	</div>
</dialog>
