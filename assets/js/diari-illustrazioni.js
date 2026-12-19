// Diaries · illustrazioni nel racconto (D05–D07; vedi docs/diaries.md, «Illustrazioni»).
// Due modi, con lo stesso risultato:
// - trascinamento (desktop, mouse): si trascina una tile su uno spazio;
// - «tocca e inserisci» (mouse, touch, tastiera): si sceglie la tile (resta premuta), compare l'avviso,
//   poi clic, tocco o Invio su uno spazio la inserisce. Esc, «Annulla» o un nuovo clic sulla tile annullano.
// L'illustrazione entra all'inizio o alla fine dello spazio, dalla parte più vicina al punto in cui si
// lascia o si tocca (da tastiera all'inizio); ⇄ la sposta dall'altra parte, ✕ la toglie. Al massimo 3 per spazio.
// Le illustrazioni di ogni racconto finiscono nel suo campo nascosto «elementi» come
// [{spazio, codice, fine}], nell'ordine in cui compaiono: il server ricontrolla tutto.

const MASSIMO = 3;
const diario = document.querySelector('[data-diario]');
const colonna = document.querySelector('[data-illustrazioni]');
const pannello = document.querySelector('[data-pannello]');

if (diario && colonna) {
	const avviso = diario.querySelector('[data-avviso]');
	const avvisoTesto = avviso.querySelector('[data-avviso-testo]');
	const avvisoImmagine = avviso.querySelector('[data-avviso-immagine]');
	const annuncio = diario.querySelector('[data-annuncio]');
	const avvisoNome = avviso.querySelector('[data-avviso-nome]');
	const avvisoCosa = avviso.querySelector('[data-avviso-cosa]');
	const apri = diario.querySelector('[data-pannello-apri]');
	// Le tile della colonna (desktop) e del pannello (mobile): stesse illustrazioni
	const tiles = [...document.querySelectorAll('.illustrazione-tile')];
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
			[...spazio.querySelectorAll('[data-codice]')].map((el) => ({
				spazio: spazio.dataset.spazio,
				codice: el.dataset.codice,
				fine: Boolean(el.closest('[data-elementi-fine]')),
			})),
		);
		racconto.querySelector('[data-elementi-campo]').value = JSON.stringify(elementi);
	};

	const domandaDi = (spazio) => spazio.querySelector('[data-testo]').dataset.domanda;

	// Lo spazio va a capo con il testo: si guarda se il punto è più vicino al suo inizio o alla sua fine
	const allaFine = (spazio, x, y) => {
		if (x === undefined || !spazio.querySelector('[data-testo]').textContent.trim()) return false;
		const righe = spazio.getClientRects();
		const prima = righe[0];
		const ultima = righe[righe.length - 1];
		const distanza = (rett, lato) => Math.hypot(x - rett[lato], y - (rett.top + rett.bottom) / 2);
		return distanza(ultima, 'right') < distanza(prima, 'left');
	};

	const bottoneSposta = (elemento, nome) => {
		const sposta = elemento.querySelector('.spazio-sposta');
		const fine = Boolean(elemento.closest('[data-elementi-fine]'));
		const testo = `Sposta «${nome}» ${fine ? "all'inizio" : 'alla fine'} della risposta`;
		sposta.setAttribute('aria-label', testo);
		sposta.title = testo;
	};

	const inserisci = (spazio, tile, fine = false) => {
		const contenitore = spazio.querySelector(fine ? '[data-elementi-fine]' : '[data-elementi]');
		if (spazio.querySelectorAll('[data-codice]').length >= MASSIMO) {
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
		const sposta = document.createElement('button');
		sposta.type = 'button';
		sposta.className = 'spazio-sposta';
		elemento.append(immagine, togli, sposta);
		contenitore.append(elemento);
		bottoneSposta(elemento, nome);
		aggiorna(spazio.closest('[data-racconto]'));
		annuncia(`«${nome}» inserita ${fine ? 'alla fine di' : 'in'} «${domandaDi(spazio)}»`);
		return true;
	};

	// Avviso in basso (D07, M03): l'illustrazione scelta e cosa fare. Senza argomenti: quello della scelta
	const mostraAvviso = (testo, tile = scelta) => {
		avvisoImmagine.hidden = !tile || Boolean(testo);
		if (tile) avvisoImmagine.src = tile.querySelector('img').src;
		avvisoNome.hidden = Boolean(testo);
		avvisoNome.textContent = tile?.dataset.nome ?? '';
		avvisoCosa.textContent = testo ?? avvisoTesto.dataset.modello;
		avviso.hidden = false;
		diario.classList.add('is-avviso');
	};
	const nascondiAvviso = () => {
		avviso.hidden = true;
		diario.classList.remove('is-avviso');
	};
	// Dopo Esc o «Annulla» il fuoco torna alla tile, o a «Illustrazioni» se la tile è nel pannello chiuso
	const torna = (tile) => (tile && tile.offsetParent !== null ? tile : apri)?.focus();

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
		annuncia(`${tile.dataset.nome}: ${avvisoTesto.dataset.modello}`);
	};

	tiles.forEach((tile) => {
		tile.addEventListener('click', () => {
			if (pannello?.open && pannello.contains(tile)) pannello.close();
			scegli(tile);
		});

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
		if (spazio) inserisci(spazio, trascinata, allaFine(spazio, evento.clientX, evento.clientY));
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
			// Spostare un'illustrazione dall'altra parte della risposta
			const sposta = evento.target.closest?.('.spazio-sposta');
			if (sposta) {
				const elemento = sposta.closest('[data-codice]');
				const spazio = elemento.closest('.spazio');
				const nome = elemento.querySelector('img').alt;
				const fine = !elemento.closest('[data-elementi-fine]');
				spazio.querySelector(fine ? '[data-elementi-fine]' : '[data-elementi]').append(elemento);
				bottoneSposta(elemento, nome);
				aggiorna(spazio.closest('[data-racconto]'));
				annuncia(`«${nome}» spostata ${fine ? 'alla fine' : "all'inizio"}`);
				elemento.querySelector('.spazio-sposta').focus();
				return;
			}
			if (!scelta || !raccontoDi(evento)) return;
			const spazio = evento.target.closest('.spazio');
			if (!spazio) return;
			evento.preventDefault();
			evento.stopPropagation();
			// Un clic senza puntatore (detail 0) non ha una posizione: va all'inizio
			const fine = evento.detail > 0 && allaFine(spazio, evento.clientX, evento.clientY);
			if (inserisci(spazio, scelta, fine)) annulla();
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
		torna(tile);
	});
	avviso.querySelector('[data-avviso-annulla]').addEventListener('click', () => {
		const tile = scelta;
		annulla();
		torna(tile);
	});

	// M02 · Il pannello dal basso (mobile): schede, ✕, tocco fuori, maniglia trascinata giù
	if (pannello && apri) {
		apri.addEventListener('click', () => {
			annulla();
			pannello.showModal();
		});
		pannello.querySelector('[data-pannello-chiudi]').addEventListener('click', () => pannello.close());
		pannello.addEventListener('click', (evento) => {
			if (evento.target === pannello) pannello.close();
		});
		pannello.addEventListener('close', () => {
			pannello.style.translate = '';
			if (!scelta) apri.focus();
		});

		const schede = [...pannello.querySelectorAll('[role="tab"]')];
		const mostraScheda = (scheda) => {
			schede.forEach((s) => {
				const attiva = s === scheda;
				s.setAttribute('aria-selected', String(attiva));
				s.tabIndex = attiva ? 0 : -1;
				document.getElementById(s.getAttribute('aria-controls')).hidden = !attiva;
			});
			scheda.focus();
		};
		schede.forEach((scheda, i) => {
			scheda.addEventListener('click', () => mostraScheda(scheda));
			scheda.addEventListener('keydown', (evento) => {
				const passo = { ArrowRight: 1, ArrowLeft: -1 }[evento.key];
				if (!passo) return;
				evento.preventDefault();
				mostraScheda(schede[(i + passo + schede.length) % schede.length]);
			});
		});

		const maniglia = pannello.querySelector('[data-pannello-maniglia]');
		let inizio = null;
		maniglia.addEventListener('pointerdown', (evento) => {
			inizio = evento.clientY;
			maniglia.setPointerCapture(evento.pointerId);
		});
		maniglia.addEventListener('pointermove', (evento) => {
			if (inizio === null) return;
			pannello.style.translate = `0 ${Math.max(0, evento.clientY - inizio)}px`;
		});
		const lascia = (evento) => {
			if (inizio === null) return;
			const spostamento = evento.clientY - inizio;
			inizio = null;
			if (spostamento > 80) pannello.close();
			else pannello.style.translate = '';
		};
		maniglia.addEventListener('pointerup', lascia);
		maniglia.addEventListener('pointercancel', lascia);
	}
}
