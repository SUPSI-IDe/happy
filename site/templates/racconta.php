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
	'js'     => ['assets/js/diari.js', 'assets/js/diari-illustrazioni.js', 'assets/js/diari-istruzioni.js'],
	'colore' => $colore,
	'footer' => false,
	'main'   => 'diario-pagina colore-' . $colore,
], slots: true);
?>
	<?php if ($inviato !== null): ?>
		<?php snippet('diari/conferma', ['diario' => $inviato ?: null]) ?>
	<?php else: ?>
	<?php if ($benvenuto): ?>
		<?php snippet('diari/benvenuto', ['racconti' => $racconti, 'attivo' => $attivo]) ?>
	<?php endif ?>

	<div class="diario" data-diario data-invio="<?= $page->url() ?>.json">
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
			<?php snippet('diari/illustrazioni', ['gruppi' => $gruppi]) ?>
		</aside>

		<div class="foglio">
			<h1 class="foglio-titolo" tabindex="-1"><?= $page->apertura()->or('Caro diario,')->esc() ?></h1>
			<?php foreach ($racconti as $racconto): ?>
				<form class="racconto colore-<?= $racconto->colore()->esc('attr') ?>" id="diario-<?= $racconto->slug() ?>" method="post" action="<?= $page->url() ?>" data-racconto="<?= $racconto->slug() ?>" data-colore="<?= $racconto->colore()->esc('attr') ?>" <?= $racconto->is($attivo) ? '' : 'hidden' ?>>
					<input type="hidden" name="profilo" value="<?= $racconto->slug() ?>">
					<input type="hidden" name="gettone" value="<?= esc($gettone, 'attr') ?>">
					<input type="hidden" name="elementi" value="[]" data-elementi-campo>
					<?php /* Anti-spam: un campo che le persone non vedono e non raggiungono; deve restare vuoto */ ?>
					<div class="solo-screen-reader" aria-hidden="true">
						<label>Non compilare <input type="text" name="sito" tabindex="-1" autocomplete="off"></label>
					</div>
					<?php snippet('diari/racconto', ['racconto' => $racconto, 'valori' => $racconto->is($attivo) ? $valori : []]) ?>
				</form>
			<?php endforeach ?>
			<p class="solo-screen-reader" id="spazio-aiuto">Scrivi la tua risposta. Invio per salvare, Esc per annullare.</p>
		</div>

		<div class="diario-invio">
			<?php /* D07 · l'illustrazione scelta, in attesa dello spazio */ ?>
			<div class="diario-avviso" data-avviso hidden>
				<img class="diario-avviso-immagine" src="" alt="" data-avviso-immagine>
				<span class="diario-avviso-testo" data-avviso-testo data-modello="<?= $page->inserisci_avviso()->esc('attr') ?>" data-massimo="<?= $page->inserisci_massimo()->or('In questo spazio ci sono già 3 illustrazioni: togline una per aggiungerne un\'altra.')->esc('attr') ?>"><span class="diario-avviso-nome" data-avviso-nome></span> <span class="diario-avviso-cosa" data-avviso-cosa></span></span>
				<button class="diario-avviso-annulla" type="button" data-avviso-annulla><?= $page->inserisci_annulla()->esc() ?><span class="diario-avviso-esc"> (Esc)</span></button>
			</div>
			<p class="solo-screen-reader" role="status" data-annuncio></p>
			<p class="diario-errore" role="alert" data-errore data-rete="<?= $page->errore()->esc('attr') ?>" <?= $errore ? '' : 'hidden' ?>><?= esc($errore ?? '') ?></p>
			<div class="diario-invio-bottoni">
				<?php if ($gruppi !== []): ?>
					<button class="bottone bottone--contorno diario-apri-pannello" type="button" data-pannello-apri aria-haspopup="dialog"><?= $page->illustrazioni_mobile()->esc() ?></button>
				<?php endif ?>
				<button class="bottone bottone--pieno diario-bottone" type="submit" form="diario-<?= $attivo?->slug() ?>" data-condividi><?= $page->invio_bottone()->esc() ?></button>
			</div>
			<p class="diario-nota"><?= $page->invio_frase()->kirbytextinline() ?></p>
		</div>
	</div>

	<?php snippet('diari/istruzioni', ['illustrazioni' => $gruppi !== []]) ?>

	<?php /* M02 · Illustrazioni su mobile: pannello dal basso con le schede */ ?>
	<?php snippet('diari/pannello', ['gruppi' => $gruppi]) ?>

	<?php /* D09 · Spazi vuoti: solo con JavaScript, prima dell'invio */ ?>
	<dialog class="finestra" data-mancanti aria-labelledby="mancanti-titolo" aria-describedby="mancanti-testo">
		<p class="diario-etichetta"><?= $page->mancanti_etichetta()->esc() ?></p>
		<h2 class="finestra-titolo" id="mancanti-titolo"><?= $page->mancanti_titolo()->esc() ?></h2>
		<p id="mancanti-testo" data-mancanti-testo data-modello="<?= $page->mancanti_testo()->esc('attr') ?>"></p>
		<div class="finestra-azioni">
			<button class="bottone bottone--pieno diario-bottone" type="button" data-mancanti-invia><?= $page->mancanti_invia()->esc() ?></button>
			<button class="finestra-link" type="button" data-mancanti-torna><?= $page->mancanti_torna()->esc() ?></button>
		</div>
		<p class="benvenuto-nota"><?= $page->mancanti_privacy()->kirbytextinline() ?></p>
	</dialog>
	<?php endif ?>
<?php endsnippet() ?>
