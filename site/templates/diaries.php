<?php
/**
 * A01 · Archivio dei diari (vedi docs/diaries.md, «Archivio»).
 * Filtri e ricerca sono un modulo GET: funzionano senza JavaScript (con il bottone «Applica»);
 * con JavaScript (diari-archivio.js) si applicano appena cambiano.
 */
$etichette = ['corpo' => $page->filtro_corpo()->or('Parte del corpo'), 'luogo' => $page->filtro_luogo()->or('Luogo'), 'strumento' => $page->filtro_strumento()->or('Strumento')];
$attivi = [];
foreach (['corpo', 'luogo', 'strumento'] as $filtro) {
	$voci = diariVoci($page, $filtro);
	if ($filtri[$filtro] !== []) {
		$attivi[] = $etichette[$filtro] . ': ' . implode(', ', array_map(fn ($c) => $voci[$c], $filtri[$filtro]));
	}
}
$filtrato = $filtri['profilo'] || $filtri['q'] !== '' || $attivi !== [];
$altriVisibili = array_filter($conteggi, fn ($c) => $c['visibile']);
$n = $trovati->count();

snippet('layout', ['css' => ['assets/css/diari.css'], 'js' => ['assets/js/diari-archivio.js'], 'main' => 'archivio-pagina'], slots: true);
?>
	<div class="archivio contenitore">
		<header class="archivio-testata">
			<h1 class="titolo-sezione"><?= $page->title()->esc() ?></h1>
			<p class="archivio-intro"><?= $page->introduzione()->esc() ?></p>
			<?php if ($racconta): ?>
				<?php snippet('bottone', ['href' => $racconta->url()], slots: true) ?><?= $page->racconta_testo()->or('Racconta la tua storia')->esc() ?><?php endsnippet() ?>
			<?php endif ?>
			<?php snippet('diari/libretto', ['classe' => 'archivio-libretto']) ?>
		</header>

		<?php if ($tutti->isEmpty()): ?>
			<p class="archivio-vuoto"><?= $page->vuoto_testo()->esc() ?></p>
		<?php else: ?>
			<form class="archivio-filtri" method="get" action="<?= $page->url() ?>" role="search" aria-label="<?= $page->cerca_testo()->or('Cerca nelle storie')->esc('attr') ?>" data-filtri>
				<div class="archivio-riga">
					<span class="archivio-riga-titolo" id="filtro-profilo"><?= $page->filtri_profilo()->or('Profilo')->esc() ?></span>
					<ul class="archivio-chips" aria-labelledby="filtro-profilo">
						<li><a class="chip<?= $filtri['profilo'] ? '' : ' is-attivo' ?>" href="<?= $page->url() . diariQuery($filtri, ['profilo' => null]) ?>" <?= $filtri['profilo'] ? '' : 'aria-current="true"' ?>>Tutti</a></li>
						<?php foreach ($racconti as $racconto): ?>
							<?php $attivo = $filtri['profilo'] === $racconto->slug() ?>
							<li><a class="chip chip--profilo colore-<?= $racconto->colore()->esc('attr') ?><?= $attivo ? ' is-attivo' : '' ?>" href="<?= $page->url() . diariQuery($filtri, ['profilo' => $attivo ? null : $racconto->slug()]) ?>" <?= $attivo ? 'aria-current="true"' : '' ?>><?= $racconto->title()->esc() ?></a></li>
						<?php endforeach ?>
					</ul>
				</div>
				<?php if ($filtri['profilo']): ?><input type="hidden" name="profilo" value="<?= esc($filtri['profilo'], 'attr') ?>"><?php endif ?>

				<div class="archivio-riga">
					<?php if ($altriVisibili !== []): ?>
						<span class="archivio-riga-titolo"><?= $page->filtri_altri()->or('Filtra anche per')->esc() ?></span>
						<?php foreach ($altriVisibili as $filtro => $dati): ?>
							<details class="tendina-filtro" data-tendina>
								<summary class="chip<?= $filtri[$filtro] !== [] ? ' is-attivo' : '' ?>"><?= $etichette[$filtro]->esc() ?><?php if ($filtri[$filtro] !== []): ?> <span class="chip-numero">(<?= count($filtri[$filtro]) ?>)</span><?php endif ?></summary>
								<fieldset class="tendina-filtro-voci">
									<legend class="solo-screen-reader"><?= $etichette[$filtro]->esc() ?></legend>
									<?php foreach ($dati['voci'] as $voce): ?>
										<label class="tendina-filtro-voce">
											<input type="checkbox" name="<?= $filtro ?>[]" value="<?= esc($voce['codice'], 'attr') ?>" <?= in_array($voce['codice'], $filtri[$filtro], true) ? 'checked' : '' ?>>
											<span><?= esc($voce['nome']) ?></span> <span class="tendina-filtro-numero">(<?= $voce['numero'] ?>)</span>
										</label>
									<?php endforeach ?>
								</fieldset>
							</details>
						<?php endforeach ?>
					<?php endif ?>
					<label class="archivio-cerca">
						<span class="solo-screen-reader"><?= $page->cerca_testo()->or('Cerca nelle storie')->esc() ?></span>
						<input type="search" name="q" value="<?= esc($filtri['q'], 'attr') ?>" placeholder="<?= $page->cerca_testo()->or('Cerca nelle storie')->esc('attr') ?>" maxlength="100">
					</label>
					<button class="chip archivio-applica" type="submit">Applica</button>
					<?php if ($filtrato): ?>
						<a class="archivio-azzera" href="<?= $page->url() ?>">Azzera filtri</a>
					<?php endif ?>
				</div>
			</form>

			<p class="archivio-conteggio" role="status"><?= $n === 1 ? '1 diario' : $n . ' diari' ?><?= $attivi !== [] ? ' · ' . esc(implode(' · ', $attivi)) : '' ?><?= $filtri['q'] !== '' ? ' · «' . esc($filtri['q']) . '»' : '' ?></p>

			<?php if ($n === 0): ?>
				<p class="archivio-vuoto">Nessun diario con questi filtri. <a href="<?= $page->url() ?>">Azzera filtri</a></p>
			<?php else: ?>
				<ul class="archivio-griglia<?= $filtri['profilo'] ? ' archivio-griglia--profilo' : '' ?>">
					<?php foreach ($mostrati as $i => $diario): ?>
						<li id="diario-<?= $mostrati->indexOf($diario) + 1 ?>"><?php snippet('diari/card', ['diario' => $diario, 'query' => diariQuery($filtri)]) ?></li>
					<?php endforeach ?>
				</ul>
				<?php if ($n > $mostrati->count()): ?>
					<p class="archivio-altri">
						<?php snippet('bottone', ['href' => $page->url() . (diariQuery($filtri) ?: '?') . (diariQuery($filtri) ? '&' : '') . 'pagina=' . ($pagina + 1) . '#diario-' . ($mostrati->count() + 1)], slots: true) ?><?= $page->altri_testo()->or('Mostra altri diari')->esc() ?><?php endsnippet() ?>
					</p>
				<?php endif ?>
			<?php endif ?>
		<?php endif ?>
	</div>
<?php endsnippet() ?>
