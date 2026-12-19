<?php
/**
 * Diaries (vedi docs/diaries.md): i profili, gli slot delle illustrazioni e i metodi che usano i template
 * e il pannello. L'invio è in src/salva.php, l'export CSV in src/esporta.php.
 */

use Kirby\Cms\Page;

require_once __DIR__ . '/src/salva.php';
require_once __DIR__ . '/src/esporta.php';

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
	'pageMethods' => [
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
