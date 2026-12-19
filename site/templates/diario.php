<?php
/**
 * A02 · Diario pubblicato: profilo, strumento, mese di pubblicazione, il racconto in sola lettura,
 * precedente/successivo (dentro i filtri con cui si è arrivati) e l'invito a raccontare.
 * Un diario non pubblicato (bozza) Kirby non lo mostra: qui arrivano solo i diari unlisted.
 */
$strumenti = diariStrumenti($page);
$mese = diariMese($page->pubblicato()->value());
$colore = $racconto?->colore()->value() ?? 'verde-salvia';
// Il titolo della scheda e per i lettori di schermo (lo slug d-xxxxxx non dice niente)
$titolo = 'Diario di ' . Str::lower($racconto?->title()->value() ?? '') . ($mese ? ', ' . $mese : '');

snippet('layout', ['css' => ['assets/css/diari.css'], 'main' => 'pubblicato-pagina colore-' . $colore, 'colore' => $colore, 'titoloPagina' => $titolo], slots: true);
?>
	<article class="pubblicato" aria-labelledby="titolo-diario">
		<a class="pubblicato-torna" href="<?= $archivio->url() . $query ?>"><span aria-hidden="true">←</span> Torna all'archivio</a>
		<h1 class="solo-screen-reader" id="titolo-diario"><?= esc($titolo) ?></h1>
		<p class="pubblicato-dati">
			<?php if ($racconto): ?><span class="pubblicato-profilo"><?= $racconto->title()->esc() ?></span><?php endif ?>
			<span><?= esc(implode(' · ', array_filter([implode(', ', $strumenti), $mese ? 'pubblicato a ' . $mese : '']))) ?></span>
		</p>
		<?php if ($racconto): ?>
			<div class="foglio foglio--letto">
				<p class="foglio-titolo" aria-hidden="true"><?= $racconta?->apertura()->or('Caro diario,')->esc() ?></p>
				<div class="racconto colore-<?= esc($colore, 'attr') ?>">
					<?php snippet('diari/racconto', ['racconto' => $racconto, 'contenuto' => diariContenuto($page)]) ?>
				</div>
			</div>
		<?php endif ?>
		<nav class="pubblicato-navigazione" aria-label="Altri diari">
			<?php if ($precedente): ?>
				<a class="bottone bottone--pieno pubblicato-precedente" href="<?= $precedente->url() . $query ?>"><span aria-hidden="true">←</span> Diario precedente</a>
			<?php endif ?>
			<a class="pubblicato-archivio" href="<?= $archivio->url() . $query ?>">Torna all'archivio</a>
			<?php if ($successivo): ?>
				<a class="bottone bottone--pieno pubblicato-successivo" href="<?= $successivo->url() . $query ?>">Diario successivo <span aria-hidden="true">→</span></a>
			<?php endif ?>
		</nav>
		<?php if ($racconta): ?>
			<aside class="pubblicato-invito" aria-labelledby="titolo-invito">
				<h2 class="pubblicato-invito-titolo" id="titolo-invito">Vuoi raccontare anche tu la tua storia?</h2>
				<?php snippet('bottone', ['href' => $racconta->url()], slots: true) ?><?= $archivio->racconta_testo()->or('Racconta la tua storia')->esc() ?><?php endsnippet() ?>
			</aside>
		<?php endif ?>
	</article>
<?php endsnippet() ?>
