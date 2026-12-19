// Diaries · istruzioni (D02; vedi docs/diaries.md, «Benvenuto, istruzioni, profili»).
// Si aprono dopo il benvenuto e da «Rivedi le istruzioni». I fumetti si mettono accanto a ciò che
// spiegano (posizione calcolata qui, rifatta se la finestra cambia) e compaiono uno alla volta,
// tutti insieme se il sistema chiede meno movimento. Clic ovunque, Esc o il bottone le chiudono.

const finestra = document.querySelector('[data-istruzioni]');
const diario = document.querySelector('[data-diario]');

if (finestra && diario) {
	const apri = diario.querySelector('[data-istruzioni-apri]');
	const fumetti = [...finestra.querySelectorAll('[data-istruzione]')];
	const desktop = matchMedia('(min-width: 64rem)');
	const fermo = matchMedia('(prefers-reduced-motion: reduce)');
	const DISTANZA = 12;
	let attese = [];
	let ritorno = null; // dove torna il fuoco quando si chiudono

	const visibile = (el) => el && el.getClientRects().length > 0;
	const racconto = () => diario.querySelector('[data-racconto]:not([hidden])');

	// A cosa punta ogni fumetto, e da che parte sta
	const bersaglio = (verso) => {
		switch (verso) {
			case 'profilo':
				return [diario.querySelector('.diario-tendina'), desktop.matches ? 'destra' : 'sotto'];
			case 'illustrazioni':
				return desktop.matches
					? [diario.querySelector('.illustrazioni-griglia'), 'destra']
					: [diario.querySelector('[data-pannello-apri]'), 'sopra'];
			case 'domande': {
				const spazi = [...(racconto()?.querySelectorAll('.spazio-testo') ?? [])];
				const testo = spazi[1] ?? spazi[0];
				return [testo, 'sotto'];
			}
			case 'invio':
				return [diario.querySelector('[data-condividi]'), 'sopra'];
		}
		return [null, 'sotto'];
	};

	const sovrapposti = (a, b) => !(a.right <= b.left || a.left >= b.right || a.bottom <= b.top || a.top >= b.bottom);

	const posiziona = () => {
		const piazzati = [];
		const larga = innerWidth;
		for (const fumetto of fumetti) {
			const [el, lato] = bersaglio(fumetto.dataset.istruzione);
			if (!visibile(el)) {
				fumetto.hidden = true;
				continue;
			}
			fumetto.hidden = false;
			// La prima riga del bersaglio (una domanda può andare su più righe)
			const r = el.getClientRects()[0];
			const w = fumetto.offsetWidth;
			const h = fumetto.offsetHeight;
			let x;
			let y;
			if (lato === 'destra') {
				x = r.right + DISTANZA;
				y = r.top + r.height / 2 - 24;
			} else {
				x = r.left + r.width / 2 - w / 2;
				y = lato === 'sotto' ? r.bottom + DISTANZA : r.top - h - DISTANZA;
			}
			// Il numero sporge in alto a sinistra: il fumetto resta un po' dentro dal bordo
			x = Math.min(Math.max(x, 20), larga - w - 8);
			// Se tocca un fumetto già messo, si sposta oltre (in su o in giù)
			let box = { left: x, right: x + w, top: y, bottom: y + h };
			for (const altro of piazzati) {
				if (sovrapposti(box, altro)) {
					y = lato === 'sopra' ? altro.top - h - DISTANZA / 2 : altro.bottom + DISTANZA / 2;
					box = { left: x, right: x + w, top: y, bottom: y + h };
				}
			}
			piazzati.push(box);
			// La freccia punta al centro del bersaglio
			const punta = lato === 'destra' ? r.top + r.height / 2 - y : Math.min(Math.max(r.left + r.width / 2 - x, 20), w - 20);
			fumetto.dataset.lato = lato;
			fumetto.style.setProperty('--x', `${x}px`);
			fumetto.style.setProperty('--y', `${y}px`);
			fumetto.style.setProperty('--punta', `${punta}px`);
		}
		// Su mobile «Ho capito» sta nel vuoto più grande tra i fumetti (sotto la nav, sopra la barra)
		const fine = finestra.querySelector('.istruzioni-fine');
		if (desktop.matches) {
			fine.style.removeProperty('--y');
		} else {
			const inizio = document.querySelector('[data-navbar]')?.getBoundingClientRect().bottom ?? 0;
			const fondo = diario.querySelector('.diario-invio')?.getBoundingClientRect().top ?? innerHeight;
			let cima = inizio;
			let vuoto = { da: inizio, a: inizio };
			for (const b of [...piazzati].sort((p, q) => p.top - q.top)) {
				if (b.top - cima > vuoto.a - vuoto.da) vuoto = { da: cima, a: b.top };
				cima = Math.max(cima, b.bottom);
			}
			if (fondo - cima > vuoto.a - vuoto.da) vuoto = { da: cima, a: fondo };
			fine.style.setProperty('--y', `${(vuoto.da + vuoto.a) / 2 - fine.offsetHeight / 2}px`);
		}
	};

	const chiudi = () => finestra.open && finestra.close();

	const mostra = (da) => {
		ritorno = da;
		attese.forEach(clearTimeout);
		fumetti.forEach((f) => f.classList.remove('is-visibile'));
		finestra.showModal();
		posiziona();
		finestra.querySelector('[data-istruzioni-chiudi]').focus();
		fumetti.forEach((fumetto, i) => {
			if (fermo.matches) fumetto.classList.add('is-visibile');
			else attese.push(setTimeout(() => fumetto.classList.add('is-visibile'), 300 * (i + 1)));
		});
	};

	finestra.addEventListener('click', chiudi);
	finestra.addEventListener('close', () => {
		attese.forEach(clearTimeout);
		attese = [];
		ritorno?.focus();
	});
	addEventListener('resize', () => finestra.open && posiziona());
	addEventListener('scroll', () => finestra.open && posiziona(), { passive: true });

	document.addEventListener('diari:inizia', () => requestAnimationFrame(() => mostra(diario.querySelector('.foglio-titolo'))));
	if (apri) {
		apri.hidden = false;
		apri.addEventListener('click', () => mostra(apri));
	}
}
