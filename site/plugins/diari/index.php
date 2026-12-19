<?php
/**
 * Diaries (vedi docs/diaries.md): i profili, gli slot delle illustrazioni e i metodi che usano i template
 * e il pannello. L'invio è in src/salva.php, l'export CSV in src/esporta.php.
 */

use Kirby\Cms\Page;

require_once __DIR__ . '/src/salva.php';
require_once __DIR__ . '/src/esporta.php';
require_once __DIR__ . '/src/filtri.php';
require_once __DIR__ . '/src/archivio.php';

/**
 * Un testo scritto da chi compila, da mostrare nel Panel dentro un testo Markdown: i caratteri del
 * Markdown restano caratteri e le KirbyTag non si attivano. L'HTML lo toglie già il Panel.
 */
function diariMarkdown(string $testo): string
{
	$testo = preg_replace('/([\\\\`*_\[\]#+!|~-])/u', '\\\\$1', $testo);
	$testo = str_replace('(', "(\u{200B}", $testo);
	return str_replace("\n", ' ', $testo);
}

/**
 * La pagina Diaries (l'archivio), anche quando è in bozza.
 */
function diari(): ?Page
{
	return page('diaries') ?? site()->drafts()->find('diaries');
}

Kirby::plugin('happy/diari', [
	'routes' => [
		[
			'pattern' => 'diaries/esporta.csv',
			'action'  => fn () => diariEsporta(),
		],
	],
	'hooks' => [
		// Alla prima pubblicazione il diario si segna il mese: sul sito compare quello, e l'archivio
		// ordina per questa data. Se torna in bozza e poi si ripubblica, la data resta la prima
		'page.changeStatus:after' => function (Page $newPage) {
			if ($newPage->intendedTemplate()->name() === 'diario' && $newPage->status() === 'unlisted' && $newPage->pubblicato()->isEmpty()) {
				kirby()->impersonate('kirby', fn () => $newPage->update(['pubblicato' => date('Y-m-d')]));
			}
		},
	],
	'siteMethods' => [
		// Per il Panel (site.yml, «Diari da leggere»): la pagina Diaries, anche in bozza
		'diariPagina' => fn () => diari(),
	],
	'pageMethods' => [
		// Panel del diario: le voci dei campi a spunta (codice => nome)
		'diariVoci' => function (string $filtro): array {
			return diariVoci($this->parent(), $filtro);
		},
		// Panel del diario: il racconto con le risposte al loro posto, in Markdown sicuro
		'diarioLeggibile' => function (): string {
			$racconto = $this->parent()?->find('racconta')?->find($this->profilo()->value());
			if ($racconto === null) {
				return '';
			}
			$contenuto = diariContenuto($this);
			$nomi = array_map(fn ($slot) => $slot['nome'], diariSlot($this->parent()));
			$paragrafi = [''];
			foreach ($racconto->racconto()->toBlocks() as $blocco) {
				if ($blocco->type() === 'acapo') {
					$paragrafi[] = '';
					continue;
				}
				if ($blocco->type() === 'frase') {
					$paragrafi[array_key_last($paragrafi)] .= ' ' . diariMarkdown($blocco->testo()->value() ?? '');
					continue;
				}
				$spazio = $contenuto[$blocco->codice()->value()] ?? ['testo' => '', 'elementi' => [], 'fine' => []];
				$illustrazione = fn ($codice) => '[' . diariMarkdown($nomi[$codice] ?? $codice) . ']';
				$pezzi = array_map($illustrazione, $spazio['elementi']);
				$pezzi[] = $spazio['testo'] !== '' ? '**' . diariMarkdown($spazio['testo']) . '**' : '—';
				array_push($pezzi, ...array_map($illustrazione, $spazio['fine'] ?? []));
				$paragrafi[array_key_last($paragrafi)] .= ' ' . implode(' ', $pezzi);
			}
			$testo = implode("\n\n", array_map('trim', array_filter($paragrafi)));
			return preg_replace('/ (?=[,.;:!?…])/u', '', $testo);
		},
		// Panel del diario: da dove vengono le spunte proposte all'arrivo
		'proposteTesto' => function (): string {
			$righe = [];
			foreach ($this->proposte()->toStructure() as $proposta) {
				$righe[] = '- **' . diariMarkdown($proposta->voce()->value() ?? '') . '** (' . diariMarkdown($proposta->filtro()->value() ?? '') . '): ' . diariMarkdown($proposta->origine()->value() ?? '');
			}
			return $righe === [] ? 'Nessuna proposta: nessuna illustrazione o parola riconosciuta.' : implode("\n", $righe);
		},
		// Gli slot di un gruppo (persone, luoghi, corpo) che compaiono sul sito: attivi e con un'immagine,
		// nell'ordine del pannello. Ogni slot: codice, nome, immagine (File)
		'slotAttivi' => function (string $gruppo): array {
			$slot = [];
			foreach ($this->content()->get($gruppo)->toStructure() as $riga) {
				$immagine = $riga->immagine()->toFile();
				if ($riga->attivo()->toBool() && $immagine !== null && $riga->codice()->isNotEmpty()) {
					$slot[] = [
						'codice'   => $riga->codice()->value(),
						'nome'     => $riga->nome()->value() ?? '',
						'immagine' => $immagine,
					];
				}
			}
			return $slot;
		},
		// Il nome del profilo di un diario («Genitore»), dal titolo del racconto
		'profilo_nome' => function (): string {
			$racconto = diari()?->find('racconta')?->find($this->profilo()->value() ?? '');
			return $racconto?->title()->value() ?? ($this->profilo()->value() ?? '');
		},
	],
]);
