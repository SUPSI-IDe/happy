<?php
/**
 * Ruolo «Redazione» (site/blueprints/users/redazione.yml, vedi docs/kirby.md, «Ruoli»): chi ne fa parte
 * modifica i testi e mostra o nasconde le sezioni, ma la struttura del sito resta fissa.
 *
 * I permessi del ruolo tolgono dal pannello i comandi su pagine e file. Per i campi servono dei tipi
 * propri, che per l'amministratore sono identici a quelli di Kirby e per tutti gli altri diventano:
 *   files-admin      sola lettura: non si toglie né si aggiunge un'immagine (si nasconde la sezione)
 *   structure-admin  si correggono le righe che ci sono, ma non se ne aggiungono, tolgono o riordinano
 *   select-admin, toggle-admin, number-admin   sola lettura (impostazioni d'aspetto)
 *   slug-admin, checkboxes-admin               sola lettura (codici e opzioni dei racconti dei Diaries)
 *
 * Kirby mostra comunque due comandi che qui si bloccano al salvataggio, con un messaggio:
 *   - il cestino sulle righe di un campo structure-admin;
 *   - «Bozza» o «Non elencata» per una pagina già pubblicata (pubblicare una bozza invece si può).
 * Gli stessi controlli rifiutano anche le modifiche ai campi bloccati che non passano dal pannello.
 *
 * Le sezioni si mostrano e si nascondono con l'interruttore «Mostra» (fields/mostra, tipo «mostra»). Un
 * valore vuoto o mancante vale «visibile», sul sito e nel pannello: i contenuti scritti prima
 * dell'interruttore restano sul sito e il pannello lo mostra acceso.
 * Nei template: $pagine->visibili() per un elenco di pagine, $page->mostra()->toBool(true) per una sola.
 *
 * Ogni tipo nuovo ha anche il suo componente nel pannello, in index.js.
 */

use Kirby\Cms\File;
use Kirby\Cms\ModelWithContent;
use Kirby\Cms\Page;
use Kirby\Cms\Site;
use Kirby\Exception\PermissionException;
use Kirby\Form\Form;

/**
 * Vero se chi sta lavorando nel pannello non è amministratore. Senza utente (il sito pubblico, gli
 * script) non c'è niente da bloccare.
 */
function redazioneBloccata(): bool
{
	$utente = kirby()->user();
	return $utente !== null && $utente->isAdmin() === false;
}

/**
 * Il numero di righe salvate di un campo structure.
 */
function redazioneRighe(ModelWithContent $modello, string $campo): int
{
	return count($modello->content()->get($campo)->yaml());
}

/**
 * Prima di salvare: i campi bloccati devono avere lo stesso valore di prima e i campi structure-admin lo
 * stesso numero di righe. $valori sono i valori nuovi, nello stesso formato di Form::toFormValues().
 */
function redazioneControlla(ModelWithContent $modello, array $valori): void
{
	if (redazioneBloccata() === false) {
		return;
	}

	$prima = Form::for($modello)->toFormValues();

	foreach ($modello->blueprint()->fields() as $nome => $campo) {
		$tipo = $campo['type'] ?? null;

		if (array_key_exists($nome, $valori) === false) {
			continue;
		}

		if ($tipo === 'structure-admin' && count($valori[$nome] ?? []) !== count($prima[$nome] ?? [])) {
			throw new PermissionException(
				message: 'Nel campo «' . ($campo['label'] ?? $nome) . '» le righe non si possono aggiungere né cancellare: si possono solo modificare. Annulla le modifiche e riprova.'
			);
		}

		if (in_array($tipo, ['files-admin', 'select-admin', 'toggle-admin', 'number-admin'], true) && $valori[$nome] != ($prima[$nome] ?? null)) {
			throw new PermissionException(
				message: 'Il campo «' . ($campo['label'] ?? $nome) . '» lo può cambiare solo chi amministra il sito.'
			);
		}
	}
}

// Un tipo «-admin»: come il tipo di Kirby, ma in sola lettura per chi non è amministratore.
// Kirby segue un solo livello di «extends»: se il tipo di Kirby ne estende a sua volta un altro
// (select → radio, slug → text), si parte dalla sua definizione completa, altrimenti si perde
// metà del campo (per select-admin le opzioni: il pannello mostrava la tendina vuota)
$soloAdmin = function (string $tipo): array {
	$file = kirby()->root('kirby') . '/config/fields/' . $tipo . '.php';
	$kirbyTipo = is_file($file) === true ? require $file : [];
	$base = isset($kirbyTipo['extends']) === true ? $kirbyTipo : ['extends' => $tipo];

	return array_replace_recursive($base, [
		'props' => [
			'disabled' => fn (bool|null $disabled = null): bool => $disabled === true || redazioneBloccata(),
		],
	]);
};

Kirby::plugin('happy/redazione', [
	'fields' => [
		// L'interruttore «Mostra»: un toggle che, se nel file manca, vale il suo default (acceso).
		// Il toggle di Kirby invece nel pannello mostra spento un valore mancante.
		'mostra' => [
			'extends' => 'toggle',
			'methods' => [
				'emptyValue' => fn () => null,
			],
		],

		'files-admin'  => $soloAdmin('files'),
		'select-admin' => $soloAdmin('select'),
		'toggle-admin' => $soloAdmin('toggle'),
		'number-admin' => $soloAdmin('number'),
		'slug-admin'   => $soloAdmin('slug'),
		'checkboxes-admin' => $soloAdmin('checkboxes'),

		// Le righe che ci sono restano modificabili; niente «Aggiungi», «Duplica» né trascinamento.
		// Il cestino Kirby lo mostra lo stesso: lo blocca redazioneControlla() al salvataggio.
		// Un elenco vuoto è in sola lettura (con max: 0 Kirby mostrerebbe di nuovo «Aggiungi»).
		'structure-admin' => [
			'extends'  => 'structure',
			'computed' => [
				'sortable' => function (): bool|null {
					return redazioneBloccata() ? false : $this->sortable;
				},
				'duplicate' => function (): bool|null {
					return redazioneBloccata() ? false : $this->duplicate;
				},
				'batch' => function (): bool|null {
					return redazioneBloccata() ? false : $this->batch;
				},
				'max' => function (): int|null {
					return redazioneBloccata() ? redazioneRighe($this->model(), $this->name()) : $this->max;
				},
				'disabled' => function (): bool {
					return $this->disabled === true || (redazioneBloccata() && redazioneRighe($this->model(), $this->name()) === 0);
				},
			],
		],
	],
	'hooks' => [
		'page.update:before' => fn (Page $page, array $values) => redazioneControlla($page, $values),
		'site.update:before' => fn (Site $site, array $values) => redazioneControlla($site, $values),
		'file.update:before' => fn (File $file, array $values) => redazioneControlla($file, $values),

		// Pubblicare una bozza sì; togliere dal sito una pagina pubblicata no: per nasconderla c'è «Mostra».
		// Eccezione: un diario dei Diaries si toglie dal sito rimettendolo in bozza (docs/diaries.md)
		'page.changeStatus:before' => function (Page $page, string $status) {
			if (redazioneBloccata() === false || $page->intendedTemplate()->name() === 'diario') {
				return;
			}

			$daPubblicata = $page->isListed() && $status !== 'listed';
			$daNonElencata = $page->isUnlisted() && $status === 'draft';

			if ($daPubblicata || $daNonElencata) {
				throw new PermissionException(
					message: 'Una pagina pubblicata non si può togliere dal sito. Per nasconderla usa l\'interruttore «Mostra» nella pagina.'
				);
			}
		},
	],
	'pagesMethods' => [
		// Le pagine con l'interruttore «Mostra» acceso (o mai toccato)
		'visibili' => function () {
			return $this->filter(fn (Page $pagina) => $pagina->mostra()->toBool(true));
		},
	],
]);
