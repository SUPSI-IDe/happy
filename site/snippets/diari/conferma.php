<?php
/**
 * D10 · Diario inviato: il ringraziamento, il diario appena inviato in sola lettura (gli spazi vuoti come
 * «—») e «Torna alla home». Senza diario (un invio scartato dall'anti-spam) solo il ringraziamento.
 * Uso: snippet('diari/conferma', ['diario' => $pagina o null])
 */
$racconta = diari()?->find('racconta');
$racconto = $diario ? $racconta->find($diario->profilo()->value()) : null;
?>
<div class="conferma">
	<h1 class="conferma-titolo" tabindex="-1" data-conferma><?= $racconta->conferma_titolo()->esc() ?></h1>
	<p class="conferma-testo"><?= $racconta->conferma_testo()->esc() ?></p>
	<?php if ($racconto): ?>
		<div class="foglio foglio--letto">
			<p class="foglio-titolo" aria-hidden="true"><?= $racconta->apertura()->or('Caro diario,')->esc() ?></p>
			<div class="racconto colore-<?= $racconto->colore()->esc('attr') ?>">
				<?php snippet('diari/racconto', ['racconto' => $racconto, 'contenuto' => diariContenuto($diario)]) ?>
			</div>
		</div>
	<?php endif ?>
	<?php snippet('bottone', ['href' => site()->url(), 'class' => 'diario-bottone'], slots: true) ?><?= $racconta->conferma_bottone()->esc() ?><?php endsnippet() ?>
</div>
