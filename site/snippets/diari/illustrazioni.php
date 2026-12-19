<?php
/**
 * D03–D07 · Le illustrazioni nella colonna: un gruppo per Persone, Luoghi, Parti del corpo, solo gli slot
 * attivi con un'immagine. Nessuna illustrazione attiva → la sezione non c'è.
 * Ogni illustrazione è un bottone: si trascina su uno spazio oppure si sceglie (resta premuto) e poi si
 * tocca lo spazio (vedi assets/js/diari-illustrazioni.js). Servono JavaScript: senza, la sezione è nascosta.
 * Uso: snippet('diari/illustrazioni', ['gruppi' => [gruppo => ['titolo' => …, 'slot' => [...]]]])
 */
if ($gruppi === []) {
	return;
}
$racconta = $page;
?>
<section class="diario-illustrazioni" aria-labelledby="illustrazioni-titolo" data-illustrazioni>
	<h2 class="diario-etichetta" id="illustrazioni-titolo"><?= $racconta->illustrazioni_etichetta()->esc() ?></h2>
	<p class="diario-illustrazioni-testo" id="illustrazioni-testo"><?= $racconta->illustrazioni_testo()->esc() ?></p>
	<?php foreach ($gruppi as $gruppo => $dati): ?>
		<h3 class="diario-etichetta diario-illustrazioni-gruppo" id="gruppo-<?= $gruppo ?>"><?= esc($dati['titolo'] ?? $gruppo) ?></h3>
		<ul class="illustrazioni-griglia" aria-labelledby="gruppo-<?= $gruppo ?>">
			<?php foreach ($dati['slot'] as $slot): ?>
				<li>
					<button class="illustrazione-tile" type="button" draggable="true" aria-pressed="false" aria-describedby="illustrazioni-testo"
						data-illustrazione="<?= esc($slot['codice'], 'attr') ?>" data-nome="<?= esc($slot['nome'], 'attr') ?>" title="<?= esc($slot['nome'], 'attr') ?>">
						<img src="<?= $slot['immagine']->url() ?>" alt="<?= esc($slot['nome'], 'attr') ?>" draggable="false">
					</button>
				</li>
			<?php endforeach ?>
		</ul>
	<?php endforeach ?>
</section>
