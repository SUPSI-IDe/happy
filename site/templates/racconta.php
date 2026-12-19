<?php
/**
 * Compilazione dei Diaries (D01–D10, M01–M05): la colonna con il profilo, il foglio con i 4 racconti
 * (uno solo visibile alla volta) e la barra d'invio fissa. Ogni racconto è un modulo a sé: si invia solo
 * il profilo attivo. diari.js rende scrivibili gli spazi, cambia profilo senza ricaricare (le risposte
 * degli altri profili restano nella pagina) e avvisa se si esce con un diario iniziato.
 * Senza JavaScript gli spazi sono campi di testo e il profilo si cambia con la tendina e «Cambia».
 * Vedi docs/diaries.md, «Compilazione».
 */
$colore = $attivo?->colore()->value() ?? 'verde-salvia';
snippet('layout', [
	'css'    => ['assets/css/diari.css'],
	'js'     => ['assets/js/diari.js'],
	'colore' => $colore,
	'footer' => false,
	'main'   => 'diario-pagina colore-' . $colore,
], slots: true);
?>
	<?php if ($benvenuto): ?>
		<?php snippet('diari/benvenuto', ['racconti' => $racconti, 'attivo' => $attivo]) ?>
	<?php endif ?>

	<div class="diario" data-diario>
		<aside class="diario-colonna" aria-label="<?= $page->profilo_etichetta()->esc('attr') ?>">
			<form class="diario-profilo" method="get" action="<?= $page->url() ?>">
				<input type="hidden" name="inizia" value="1">
				<label class="diario-etichetta" for="diario-profilo"><?= $page->profilo_etichetta()->esc() ?></label>
				<span class="diario-tendina">
					<select id="diario-profilo" name="profilo" data-profilo>
						<?php foreach ($racconti as $racconto): ?>
							<option value="<?= $racconto->slug() ?>" data-colore="<?= $racconto->colore()->esc('attr') ?>" <?= $racconto->is($attivo) ? 'selected' : '' ?>><?= $racconto->title()->esc() ?></option>
						<?php endforeach ?>
					</select>
				</span>
				<button class="diario-cambia" type="submit">Cambia</button>
			</form>
			<button class="diario-link" type="button" data-istruzioni-apri hidden>
				<span class="diario-link-desktop"><?= $page->istruzioni_rivedi()->esc() ?></span>
				<span class="diario-link-mobile"><?= $page->istruzioni_mobile()->esc() ?></span>
			</button>
		</aside>

		<div class="foglio">
			<h1 class="foglio-titolo" tabindex="-1"><?= $page->apertura()->or('Caro diario,')->esc() ?></h1>
			<?php foreach ($racconti as $racconto): ?>
				<form class="racconto colore-<?= $racconto->colore()->esc('attr') ?>" id="diario-<?= $racconto->slug() ?>" method="post" action="<?= $page->url() ?>" data-racconto="<?= $racconto->slug() ?>" data-colore="<?= $racconto->colore()->esc('attr') ?>" <?= $racconto->is($attivo) ? '' : 'hidden' ?>>
					<input type="hidden" name="profilo" value="<?= $racconto->slug() ?>">
					<?php snippet('diari/racconto', ['racconto' => $racconto]) ?>
				</form>
			<?php endforeach ?>
			<p class="solo-screen-reader" id="spazio-aiuto">Scrivi la tua risposta. Invio per salvare, Esc per annullare.</p>
		</div>

		<div class="diario-invio">
			<button class="bottone bottone--pieno diario-bottone" type="submit" form="diario-<?= $attivo?->slug() ?>" data-condividi><?= $page->invio_bottone()->esc() ?></button>
			<p class="diario-nota"><?= $page->invio_frase()->kirbytextinline() ?></p>
		</div>
	</div>
<?php endsnippet() ?>
