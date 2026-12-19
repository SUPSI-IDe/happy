<?php
/**
 * Card di un diario (H02, A01): le prime due illustrazioni (o quella del profilo), l'inizio del racconto
 * o la frase per la card, profilo · strumento, «ha trovato una soluzione», «leggi →».
 * Tutta la card porta al diario; il link vero è «leggi», con un nome completo per i lettori di schermo.
 * Uso: snippet('diari/card', ['diario' => $pagina, 'query' => '?profilo=…' (i filtri da portare con sé)])
 */
$racconto = diariRacconto($diario);
$strumenti = diariStrumenti($diario);
$illustrazioni = diariIllustrazioniCard($diario);
$mese = diariMese($diario->pubblicato()->value());
?>
<article class="card-diario colore-<?= $racconto?->colore()->esc('attr') ?? 'verde-salvia' ?>">
	<div class="card-diario-illustrazioni" aria-hidden="true">
		<?php foreach ($illustrazioni as $illustrazione): ?>
			<img src="<?= esc($illustrazione['url'], 'attr') ?>" alt="" loading="lazy">
		<?php endforeach ?>
	</div>
	<p class="card-diario-testo">«<?= esc(diariAnteprima($diario)) ?>»</p>
	<p class="card-diario-dati"><?= esc(implode(' · ', array_filter([$racconto?->title()->value(), implode(', ', $strumenti)]))) ?></p>
	<div class="card-diario-piede">
		<?php if (diariHaSoluzione($diario)): ?>
			<span class="card-diario-soluzione">ha trovato una soluzione</span>
		<?php endif ?>
		<a class="card-diario-leggi" href="<?= $diario->url() . ($query ?? '') ?>">leggi<span class="solo-screen-reader"> il diario: <?= esc(implode(', ', array_filter([$racconto?->title()->value(), $mese]))) ?></span> <span aria-hidden="true">→</span></a>
	</div>
</article>
