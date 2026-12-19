<?php
/**
 * Struttura comune a tutte le pagine: link "Vai al contenuto" (per la tastiera), navigazione,
 * <main id="contenuto"> con il contenuto della pagina (un solo h1) e piè di pagina.
 * Uso nei template: snippet('layout', slots: true) … endsnippet()
 * Con 'main' => 'classi' il <main> riceve delle classi, per esempio il fondo colorato di un profilo.
 * Solo per i Diaries: 'css' e 'js' aggiungono i loro file (diari.css, diari.js), 'colore' colora la
 * navbar con il colore di un profilo, 'footer' => false toglie il piè di pagina (la compilazione ha la
 * barra d'invio fissa in basso).
 * Nel <head>: titolo della scheda, descrizione e anteprima del link (Sito → Condivisione), favicon (il
 * musicista col violino su verde: favicon.ico nella radice, PNG da 16, 32, 180 e 192 px in assets/images).
 */
// Prima ciò che distingue la pagina: con molte schede aperte si legge quello, e lo screen reader lo dice per primo
$titolo = isset($titoloPagina) ? $titoloPagina . ' – ' . $site->title() : ($page->isHomePage() ? $site->title() . ' – ' . $site->nome_esteso() : $page->title() . ' – ' . $site->title());
// Anteprima del link (Open Graph) e risultati di ricerca: la descrizione del profilo o quella del sito
// (se l'introduzione è nascosta con l'interruttore «Mostra», quella del sito)
$intro = $page->intro_mostra()->toBool(true) ? $page->intro() : $site->condivisione_testo();
$descrizione = $intro->or($site->condivisione_testo())->excerpt(200)->value();
$condivisione = $site->condivisione_immagine()->toFile();
?>
<!doctype html>
<html lang="it">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= esc($titolo) ?></title>
	<?php if ($descrizione): ?>
		<meta name="description" content="<?= esc($descrizione) ?>">
		<meta property="og:description" content="<?= esc($descrizione) ?>">
	<?php endif ?>
	<meta property="og:title" content="<?= esc($titolo) ?>">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?= $page->url() ?>">
	<meta property="og:locale" content="it_CH">
	<?php if ($condivisione): ?>
		<?php $anteprima = $condivisione->crop(1200, 630, ['format' => 'jpg']) ?>
		<meta property="og:image" content="<?= $anteprima->url() ?>">
		<meta property="og:image:width" content="1200">
		<meta property="og:image:height" content="630">
		<meta property="og:image:alt" content="<?= $condivisione->alt()->esc() ?>">
		<meta name="twitter:card" content="summary_large_image">
	<?php endif ?>
	<link rel="icon" href="<?= url('favicon.ico') ?>" sizes="any">
	<link rel="icon" href="<?= url('assets/images/favicon-32x32.png') ?>" type="image/png" sizes="32x32">
	<link rel="icon" href="<?= url('assets/images/favicon-16x16.png') ?>" type="image/png" sizes="16x16">
	<link rel="icon" href="<?= url('assets/images/icon-192.png') ?>" type="image/png" sizes="192x192">
	<link rel="apple-touch-icon" href="<?= url('assets/images/apple-touch-icon.png') ?>">
	<script>document.documentElement.classList.add('js');</script>
	<link rel="preload" href="<?= url('assets/fonts/urbanist.woff2') ?>" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="<?= url('assets/fonts/fraunces.woff2') ?>" as="font" type="font/woff2" crossorigin>
	<?= css(['assets/css/fonts.css', 'assets/css/tokens.css', 'assets/css/base.css', 'assets/css/layout.css', 'assets/css/components.css', ...($css ?? [])]) ?>
</head>
<body>
	<a class="salta-al-contenuto" href="#contenuto">Vai al contenuto</a>
	<?php snippet('navbar', ['colore' => $colore ?? null]) ?>
	<main id="contenuto" <?= attr(['class' => $main ?? null]) ?>>
		<?= $slot ?>
	</main>
	<?php if (($footer ?? true) === true): ?>
		<?php snippet('footer', ['colore' => $colore ?? null]) ?>
	<?php endif ?>
	<?= js('assets/js/navbar.js', ['defer' => true]) ?>
	<?php foreach ($js ?? [] as $script): ?>
		<?= js($script, ['type' => 'module']) ?>
	<?php endforeach ?>
</body>
</html>
