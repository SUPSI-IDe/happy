// Diaries · illustrazioni nel racconto (D05–D07; vedi docs/diaries.md, «Illustrazioni»).
// Due modi, con lo stesso risultato:
// - trascinamento (desktop, mouse): si trascina una tile su uno spazio;
// - «tocca e inserisci» (mouse, touch, tastiera): si sceglie la tile (resta premuta), compare l'avviso,
//   poi clic, tocco o Invio su uno spazio la inserisce. Esc, «Annulla» o un nuovo clic sulla tile annullano.
// L'illustrazione entra all'inizio dello spazio, al massimo 3 per spazio; si toglie con ✕.
// Le illustrazioni di ogni racconto finiscono nel suo campo nascosto «elementi» come
// [{spazio, codice}], nell'ordine in cui compaiono: il server ricontrolla tutto.

const MASSIMO = 3;
const diario = document.querySelector('[data-diario]');
const colonna = document.querySelector('[data-illustrazioni]');

if (diario && colonna) {
	const avviso = diario.querySelector('[data-avviso]');
	const avvisoTesto = avviso.querySelector('[data-avviso-testo]');
	const avvisoImmagine = avviso.querySelector('[data-avviso-immagine]');
	const annuncio = diario.querySelector('[data-annuncio]');
	const tiles = [...colonna.querySelectorAll('[data-illustrazione]')];
	let scelta = null; // la tile scelta con «tocca e inserisci»
	let trascinata = null; // la tile che si sta trascinando
	let attesa = null;

	const annuncia = (testo) => {
		annuncio.textContent = '';
		requestAnimationFrame(() => (annuncio.textContent = testo));
	};

	// Il campo nascosto del racconto, rifatto da quello che c'è nella pagina
	const aggiorna = (racconto) => {
		const elementi = [...racconto.querySelectorAll('.spazio')].flatMap((spazio) =>
			[...spazio.querySelectorAll('[data-codice]')].map((el) => ({ spazio: spazio.dataset.spazio, codice: el.dataset.codice })),
		);
		racconto.querySelector('[data-elementi-campo]').value = JSON.stringify(elementi);
	};

	const domandaDi = (spazio) => spazio.querySelector('[data-testo]').dataset.domanda;

	const inserisci = (spazio, tile) => {
		const contenitore = spazio.querySelector('[data-elementi]');
		if (contenitore.children.length >= MASSIMO) {
			mostraAvviso(avvisoTesto.dataset.massimo, null);
			annuncia(avvisoTesto.dataset.massimo);
			clearTimeout(attesa);
			attesa = setTimeout(() => (scelta ? mostraAvviso() : nascondiAvviso()), 3500);
			return false;
		}
		const { illustrazione: codice, nome } = tile.dataset;
		const elemento = document.createElement('span');
		elemento.className = 'spazio-illustrazione-inserita';
		elemento.dataset.codice = codice;
		const immagine = document.createElement('img');
		immagine.src = tile.querySelector('img').src;
		immagine.alt = nome;
		immagine.draggable = false;
		const togli = document.createElement('button');
		togli.type = 'button';
		togli.className = 'spazio-togli';
		togli.setAttribute('aria-label', `Togli «${nome}»`);
		togli.title = `Togli «${nome}»`;
		elemento.append(immagine, togli);
		contenitore.append(elemento);
		aggiorna(spazio.closest('[data-racconto]'));
		annuncia(`«${nome}» inserita in «${domandaDi(spazio)}»`);
		return true;
	};

	// Avviso in basso (D07): l'illustrazione scelta e cosa fare. Senza argomenti: quello della scelta
	const mostraAvviso = (testo, tile = scelta) => {
		avvisoImmagine.hidden = !tile;
		if (tile) avvisoImmagine.src = tile.querySelector('img').src;
		avvisoTesto.textContent = testo ?? `${tile.dataset.nome}: ${avvisoTesto.dataset.modello}`;
		avviso.hidden = false;
	};
	const nascondiAvviso = () => {
		avviso.hidden = true;
	};

	const annulla = () => {
		if (!scelta) return;
		scelta.setAttribute('aria-pressed', 'false');
		scelta = null;
		diario.classList.remove('is-inserimento');
		clearTimeout(attesa);
		nascondiAvviso();
	};

	const scegli = (tile) => {
		const stessa = tile === scelta;
		annulla();
		if (stessa) return;
		scelta = tile;
		tile.setAttribute('aria-pressed', 'true');
		diario.classList.add('is-inserimento');
		mostraAvviso();
		annuncia(avvisoTesto.textContent);
	};

	tiles.forEach((tile) => {
		tile.addEventListener('click', () => scegli(tile));

		tile.addEventListener('dragstart', (evento) => {
			annulla();
			trascinata = tile;
			evento.dataTransfer.effectAllowed = 'copy';
			evento.dataTransfer.setData('text/plain', tile.dataset.nome);
			const immagine = tile.querySelector('img');
			evento.dataTransfer.setDragImage(immagine, immagine.width / 2, immagine.height / 2);
			requestAnimationFrame(() => {
				tile.classList.add('is-trascinata');
				diario.classList.add('is-trascinamento');
			});
		});
		tile.addEventListener('dragend', () => {
			tile.classList.remove('is-trascinata');
			diario.classList.remove('is-trascinamento');
			diario.querySelectorAll('.is-sopra').forEach((s) => s.classList.remove('is-sopra'));
			trascinata = null;
		});
	});

	// Il trascinamento sul racconto: lo spazio sotto il cursore si evidenzia; altrove non si lascia
	// cadere niente (il browser incollerebbe il nome come testo)
	diario.addEventListener('dragover', (evento) => {
		if (!trascinata) return;
		evento.preventDefault();
		const spazio = evento.target.closest?.('.spazio');
		evento.dataTransfer.dropEffect = spazio ? 'copy' : 'none';
		diario.querySelectorAll('.is-sopra').forEach((s) => s !== spazio && s.classList.remove('is-sopra'));
		spazio?.classList.add('is-sopra');
	});
	diario.addEventListener('drop', (evento) => {
		if (!trascinata) return;
		evento.preventDefault();
		const spazio = evento.target.closest?.('.spazio');
		if (spazio) inserisci(spazio, trascinata);
	});

	// «Tocca e inserisci»: con una tile scelta, toccare uno spazio inserisce invece di scrivere
	const raccontoDi = (evento) => evento.target.closest?.('[data-racconto]');
	diario.addEventListener(
		'pointerdown',
		(evento) => {
			if (scelta && raccontoDi(evento) && evento.target.closest('.spazio')) evento.preventDefault();
		},
		true,
	);
	diario.addEventListener(
		'click',
		(evento) => {
			// Togliere un'illustrazione
			const togli = evento.target.closest?.('.spazio-togli');
			if (togli) {
				const elemento = togli.closest('[data-codice]');
				const spazio = elemento.closest('.spazio');
				const nome = elemento.querySelector('img').alt;
				elemento.remove();
				aggiorna(spazio.closest('[data-racconto]'));
				annuncia(`«${nome}» tolta`);
				spazio.querySelector('[data-testo]').focus();
				return;
			}
			if (!scelta || !raccontoDi(evento)) return;
			const spazio = evento.target.closest('.spazio');
			if (!spazio) return;
			evento.preventDefault();
			evento.stopPropagation();
			if (inserisci(spazio, scelta)) annulla();
		},
		true,
	);
	// Da tastiera: Invio su uno spazio (raggiunto con Tab) inserisce l'illustrazione scelta
	diario.addEventListener(
		'keydown',
		(evento) => {
			if (!scelta || evento.key !== 'Enter') return;
			const spazio = evento.target.closest?.('.spazio');
			if (!spazio || !raccontoDi(evento)) return;
			evento.preventDefault();
			evento.stopImmediatePropagation();
			if (inserisci(spazio, scelta)) annulla();
		},
		true,
	);
	document.addEventListener('keydown', (evento) => {
		if (evento.key !== 'Escape' || !scelta) return;
		const tile = scelta;
		annulla();
		tile.focus();
	});
	avviso.querySelector('[data-avviso-annulla]').addEventListener('click', () => {
		const tile = scelta;
		annulla();
		tile?.focus();
	});
}
