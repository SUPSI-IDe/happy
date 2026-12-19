<?php
/**
 * M02 · Le illustrazioni su mobile: un pannello dal basso (<dialog>) con una scheda per gruppo e le
 * stesse tile della colonna (stesso data-illustrazione: le gestisce assets/js/diari-illustrazioni.js).
 * Si apre da «Illustrazioni» nella barra in basso; si chiude con ✕, toccando fuori, trascinando giù la
 * maniglia o scegliendo un'illustrazione.
 * Uso: snippet('diari/pannello', ['gruppi' => […]]) — come diari/illustrazioni
 */
if ($gruppi === []) {
	return;
}
$primo = array_key_first($gruppi);
?>
<dialog class="pannello" data-pannello aria-labelledby="pannello-titolo">
	<div class="pannello-maniglia" data-pannello-maniglia aria-hidden="true"></div>
	<div class="pannello-testa">
		<h2 class="pannello-titolo" id="pannello-titolo"><?= $page->illustrazioni_mobile()->esc() ?></h2>
		<button class="pannello-chiudi" type="button" data-pannello-chiudi aria-label="Chiudi"></button>
	</div>
	<p class="pannello-testo" id="pannello-testo"><?= $page->illustrazioni_testo_mobile()->esc() ?></p>
	<div class="pannello-schede" role="tablist" aria-labelledby="pannello-titolo">
		<?php foreach ($gruppi as $gruppo => $dati): ?>
			<button class="pannello-scheda" type="button" role="tab" id="scheda-<?= $gruppo ?>" aria-controls="pannello-<?= $gruppo ?>"
				aria-selected="<?= $gruppo === $primo ? 'true' : 'false' ?>" tabindex="<?= $gruppo === $primo ? '0' : '-1' ?>"><?= esc($dati['titolo'] ?? $gruppo) ?></button>
		<?php endforeach ?>
	</div>
	<?php foreach ($gruppi as $gruppo => $dati): ?>
		<ul class="pannello-griglia" role="tabpanel" id="pannello-<?= $gruppo ?>" aria-labelledby="scheda-<?= $gruppo ?>" <?= $gruppo === $primo ? '' : 'hidden' ?>>
			<?php foreach ($dati['slot'] as $slot): ?>
				<li>
					<button class="illustrazione-tile pannello-tile" type="button" aria-pressed="false" aria-describedby="pannello-testo"
						data-illustrazione="<?= esc($slot['codice'], 'attr') ?>" data-nome="<?= esc($slot['nome'], 'attr') ?>">
						<img src="<?= $slot['immagine']->url() ?>" alt="<?= esc($slot['nome'], 'attr') ?>" draggable="false">
					</button>
				</li>
			<?php endforeach ?>
		</ul>
	<?php endforeach ?>
</dialog>
