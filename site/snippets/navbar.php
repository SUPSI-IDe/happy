<?php
/**
 * Navigazione principale: logo a sinistra, voci a destra, una linea sotto (l'unico divisore della pagina).
 * Le voci sono la home (la presentazione) e le sezioni pubblicate e visibili (interruttore «Mostra») che
 * hanno una "Voce di menu"
 * (vedi docs/kirby.md): portano all'ancora, cioè al nome della cartella, anche dalle pagine dei profili.
 * Anche il logo porta a un'ancora (#home, la cima della pagina): così non ricarica la pagina e nessun
 * browser rimette lo scorrimento dov'era.
 * Su mobile le voci stanno dietro il pulsante menu, che apre un menu a tutto schermo con il bottone
 * "Partecipa" (testo e link da Sito → Generale); senza JavaScript restano sempre visibili.
 * Resta in alto mentre si scorre (sticky), con testo bianco sul verde salvia o, nelle pagine dei profili,
 * sul colore del profilo (nei Diaries quello del profilo scelto, che diari.js cambia).
 */
$home = $site->homePage();
$fondo = $colore ?? $page->colore()->or('verde-salvia')->value();
$voci = $home->children()->listed()->visibili()->prepend($home)->filter(fn ($voce) => $voce->voce_menu()->isNotEmpty());
// La sezione Diaries porta all'archivio (non a un'ancora) e c'è solo se l'archivio è pubblicato;
// nelle pagine dei Diaries è la voce corrente (sottolineata)
$archivio = $site->find('diaries');
$voci = $voci->filter(fn ($voce) => $voce->intendedTemplate()->name() !== 'sezione-diaries' || $archivio !== null);
$nelleDiaries = $archivio !== null && ($page->is($archivio) || $page->isDescendantOf($archivio));
?>
<header class="navbar su-colore fondo-<?= esc($fondo, 'attr') ?>" data-navbar>
	<div class="contenitore navbar-riga">
		<a class="navbar-logo" href="<?= $site->url() ?>/#<?= $home->slug() ?>" aria-label="HAPPY, pagina iniziale">Happy</a>

		<button class="navbar-menu" type="button" aria-expanded="false" aria-controls="voci-navbar" data-menu-bottone>
			<span class="navbar-menu-icona" aria-hidden="true"></span>
			<span class="solo-screen-reader">Menu</span>
		</button>

		<nav class="navbar-voci" id="voci-navbar" aria-label="Principale">
			<ul>
				<?php foreach ($voci as $voce): ?>
					<li>
						<?php if ($voce->intendedTemplate()->name() === 'sezione-diaries'): ?>
							<a class="navbar-voce" href="<?= $archivio->url() ?>" <?= $nelleDiaries ? 'aria-current="page"' : '' ?>><?= $voce->voce_menu()->esc() ?></a>
						<?php else: ?>
							<a class="navbar-voce" href="<?= $site->url() ?>/#<?= $voce->slug() ?>"><?= $voce->voce_menu()->esc() ?></a>
						<?php endif ?>
					</li>
				<?php endforeach ?>
			</ul>
			<?php if ($site->partecipa_link()->isNotEmpty()): ?>
				<?php snippet('bottone', ['href' => $site->partecipa_link()->value(), 'variante' => 'contorno', 'class' => 'navbar-partecipa'], slots: true) ?><?= $site->partecipa_testo()->esc() ?><?php endsnippet() ?>
			<?php endif ?>
		</nav>
	</div>
</header>
