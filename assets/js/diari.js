// Diaries · compilazione (template racconta). Vedi docs/diaries.md, «Compilazione».
// - Gli spazi diventano scrivibili nel testo (contenteditable): Invio o clic fuori salvano, Esc annulla.
//   Ogni risposta va anche nel campo nascosto dello spazio, così il modulo si invia come senza JavaScript.
// - La tendina del profilo cambia subito racconto e colore; le risposte degli altri profili restano nella
//   pagina (in memoria: niente cookie né archiviazione del browser). Si invia solo il profilo attivo.
// - Il benvenuto (D01) è una finestra che si chiude solo con «Inizia il tuo diario».
// - Invio (D09, D10): se ci sono spazi vuoti prima si chiede; poi il diario parte con fetch e al suo posto
//   compare la conferma. Se non si salva, compare il messaggio e le risposte restano dove sono.
// - Se si esce con un diario iniziato e non inviato, il browser chiede conferma.

const diario = document.querySelector('[data-diario]');

if (diario) {
	const main = document.querySelector('main');
	const navbar = document.querySelector('[data-navbar]');
	const tendina = diario.querySelector('[data-profilo]');

	// L'altezza vera della navbar (cambia con i caratteri e la larghezza dello schermo): la colonna fissa
	// parte da lì, così non le va mai sopra
	const misuraNavbar = () => {
		if (navbar) document.documentElement.style.setProperty('--navbar-vera', `${navbar.offsetHeight}px`);
	};
	misuraNavbar();
	window.addEventListener('resize', misuraNavbar);
	document.fonts?.ready.then(misuraNavbar);
	const condividi = diario.querySelector('[data-condividi]');
	const racconti = [...diario.querySelectorAll('[data-racconto]')];
	let inviato = false;

	// Un editor di solo testo dove il browser lo sa fare, altrimenti contenteditable normale
	const prova = document.createElement('span');
	prova.contentEditable = 'plaintext-only';
	const modo = prova.contentEditable === 'plaintext-only' ? 'plaintext-only' : 'true';

	const pulisci = (testo) => testo.replace(/\s+/g, ' ').trim();

	// L'etichetta nera sopra lo spazio che si sta scrivendo: un solo elemento nella pagina, messo sopra
	// l'inizio dello spazio e spostato a sinistra quanto basta per restare dentro lo schermo
	const etichetta = document.createElement('div');
	etichetta.className = 'spazio-etichetta';
	etichetta.setAttribute('aria-hidden', 'true');
	etichetta.hidden = true;
	document.body.append(etichetta);
	let spazioAttivo = null;
	const posizionaEtichetta = () => {
		if (!spazioAttivo) return;
		const riga = spazioAttivo.getClientRects()[0];
		if (!riga) return;
		const margine = 8;
		const larghezza = document.documentElement.clientWidth;
		etichetta.style.maxInlineSize = `${larghezza - 2 * margine}px`;
		const sinistra = Math.max(margine, Math.min(riga.left, larghezza - etichetta.offsetWidth - margine));
		etichetta.style.left = `${sinistra + window.scrollX}px`;
		etichetta.style.top = `${riga.top + window.scrollY + 4 - etichetta.offsetHeight}px`;
	};
	window.addEventListener('resize', posizionaEtichetta);

	diario.querySelectorAll('.spazio').forEach((spazio) => {
		const testo = spazio.querySelector('[data-testo]');
		const campo = spazio.querySelector('textarea');
		const domanda = testo.dataset.domanda;
		let prima = '';

		testo.contentEditable = modo;
		testo.setAttribute('role', 'textbox');
		testo.setAttribute('aria-label', domanda);
		testo.setAttribute('aria-describedby', 'spazio-aiuto');
		testo.spellcheck = true;
		spazio.dataset.etichetta = `${domanda} · Invio per salvare`;
		// Se il browser ha tenuto un testo nel campo (per esempio tornando indietro), lo si riprende
		if (campo.value) testo.textContent = pulisci(campo.value);

		const salva = () => {
			const valore = pulisci(testo.textContent);
			// Vuoto davvero, così torna la domanda (:empty)
			if (testo.textContent !== valore) testo.textContent = valore;
			campo.value = valore;
		};

		testo.addEventListener('focus', () => {
			prima = testo.textContent;
			spazioAttivo = spazio;
			etichetta.textContent = spazio.dataset.etichetta;
			etichetta.hidden = false;
			posizionaEtichetta();
		});
		testo.addEventListener('blur', () => {
			salva();
			spazioAttivo = null;
			etichetta.hidden = true;
		});
		testo.addEventListener('input', () => {
			campo.value = testo.textContent;
			posizionaEtichetta();
		});
		testo.addEventListener('keydown', (evento) => {
			if (evento.key === 'Enter') {
				evento.preventDefault();
				testo.blur();
			} else if (evento.key === 'Escape') {
				evento.preventDefault();
				testo.textContent = prima;
				testo.blur();
			}
		});
		// Incollando entra solo testo, su una riga
		testo.addEventListener('paste', (evento) => {
			evento.preventDefault();
			const incollato = pulisci(evento.clipboardData?.getData('text/plain') ?? '');
			document.execCommand('insertText', false, incollato);
		});
	});

	// Profilo: racconto visibile, colore (pagina, navbar, benvenuto), bottone d'invio, indirizzo
	const mostra = (profilo) => {
		const racconto = racconti.find((r) => r.dataset.racconto === profilo);
		if (!racconto) return;
		const colore = racconto.dataset.colore;
		racconti.forEach((r) => (r.hidden = r !== racconto));
		for (const elemento of [main, navbar]) {
			if (!elemento) continue;
			const prefisso = elemento === main ? 'colore-' : 'fondo-';
			[...elemento.classList].filter((c) => c.startsWith(prefisso)).forEach((c) => elemento.classList.remove(c));
			elemento.classList.add(prefisso + colore);
		}
		if (tendina) tendina.value = profilo;
		aggiornaTendina?.();
		condividi?.setAttribute('form', racconto.id);
		const indirizzo = new URL(location.href);
		indirizzo.searchParams.set('profilo', profilo);
		indirizzo.searchParams.set('inizia', '1');
		history.replaceState(null, '', indirizzo);
	};

	tendina?.addEventListener('change', () => mostra(tendina.value));

	// La tendina del profilo disegnata come nel sito (Figma D02): un bottone con il nome del profilo e un
	// elenco di scelte (listbox). Il <select> vero resta nascosto e tiene il valore. Frecce, Home/Fine,
	// Invio o spazio per scegliere, Esc o clic fuori per chiudere.
	let aggiornaTendina = null;
	if (tendina) {
		const contenitore = tendina.closest('.diario-tendina');
		const etichetta = diario.querySelector(`label[for="${tendina.id}"]`);
		etichetta.id ||= `${tendina.id}-etichetta`;
		const bottone = document.createElement('button');
		bottone.type = 'button';
		bottone.className = 'diario-tendina-bottone';
		bottone.id = `${tendina.id}-bottone`;
		bottone.setAttribute('aria-haspopup', 'listbox');
		bottone.setAttribute('aria-expanded', 'false');
		bottone.setAttribute('aria-labelledby', `${etichetta.id} ${bottone.id}`);
		const elenco = document.createElement('ul');
		elenco.className = 'diario-tendina-voci';
		elenco.id = `${tendina.id}-voci`;
		elenco.setAttribute('role', 'listbox');
		elenco.setAttribute('aria-labelledby', etichetta.id);
		elenco.hidden = true;
		bottone.setAttribute('aria-controls', elenco.id);
		const voci = [...tendina.options].map((opzione) => {
			const voce = document.createElement('li');
			voce.id = `${tendina.id}-${opzione.value}`;
			voce.className = `diario-tendina-voce colore-${opzione.dataset.colore}`;
			voce.setAttribute('role', 'option');
			voce.tabIndex = -1;
			voce.dataset.valore = opzione.value;
			voce.textContent = opzione.textContent.trim();
			elenco.append(voce);
			return voce;
		});
		etichetta.addEventListener('click', (evento) => {
			evento.preventDefault();
			bottone.focus();
		});
		contenitore.append(bottone, elenco);
		contenitore.classList.add('is-disegnata');

		aggiornaTendina = () => {
			const scelta = tendina.options[tendina.selectedIndex];
			bottone.textContent = scelta.textContent.trim();
			voci.forEach((voce) => voce.setAttribute('aria-selected', String(voce.dataset.valore === tendina.value)));
		};
		aggiornaTendina();

		const chiudi = (rimettiFuoco) => {
			if (elenco.hidden) return;
			elenco.hidden = true;
			bottone.setAttribute('aria-expanded', 'false');
			if (rimettiFuoco) bottone.focus();
		};
		// L'elenco è fisso sullo schermo, appena sotto il bottone (la colonna scorre e lo taglierebbe)
		const posiziona = () => {
			const rett = bottone.getBoundingClientRect();
			elenco.style.insetBlockStart = `${rett.bottom + 8}px`;
			elenco.style.insetInlineStart = `${rett.left}px`;
		};
		window.addEventListener('scroll', () => !elenco.hidden && posiziona(), { capture: true, passive: true });
		window.addEventListener('resize', () => !elenco.hidden && posiziona());
		const apri = (indice = tendina.selectedIndex) => {
			posiziona();
			elenco.hidden = false;
			bottone.setAttribute('aria-expanded', 'true');
			voci[Math.max(0, Math.min(voci.length - 1, indice))].focus();
		};
		const scegli = (voce) => {
			chiudi(true);
			if (voce.dataset.valore === tendina.value) return;
			tendina.value = voce.dataset.valore;
			tendina.dispatchEvent(new Event('change'));
		};

		bottone.addEventListener('click', () => (elenco.hidden ? apri() : chiudi(true)));
		bottone.addEventListener('keydown', (evento) => {
			if (evento.key === 'ArrowDown' || evento.key === 'ArrowUp') {
				evento.preventDefault();
				apri();
			}
		});
		elenco.addEventListener('click', (evento) => {
			const voce = evento.target.closest('[role="option"]');
			if (voce) scegli(voce);
		});
		elenco.addEventListener('keydown', (evento) => {
			const attuale = voci.indexOf(document.activeElement);
			const vai = { ArrowDown: attuale + 1, ArrowUp: attuale - 1, Home: 0, End: voci.length - 1 }[evento.key];
			if (vai !== undefined) {
				evento.preventDefault();
				voci[(vai + voci.length) % voci.length].focus();
			} else if (evento.key === 'Enter' || evento.key === ' ') {
				evento.preventDefault();
				if (attuale >= 0) scegli(voci[attuale]);
			} else if (evento.key === 'Escape') {
				evento.preventDefault();
				evento.stopPropagation();
				chiudi(true);
			} else if (evento.key === 'Tab') {
				chiudi(false);
			}
		});
		document.addEventListener('pointerdown', (evento) => {
			if (!contenitore.contains(evento.target)) chiudi(false);
		});
	}

	// D01 · Benvenuto
	const benvenuto = document.querySelector('[data-benvenuto]');
	if (benvenuto) {
		const modulo = benvenuto.querySelector('[data-benvenuto-form]');
		benvenuto.addEventListener('cancel', (evento) => evento.preventDefault());
		modulo.addEventListener('change', (evento) => {
			if (evento.target.name === 'profilo') mostra(evento.target.value);
		});
		modulo.addEventListener('submit', (evento) => {
			evento.preventDefault();
			const scelto = modulo.querySelector('input[name="profilo"]:checked');
			if (scelto) mostra(scelto.value);
			benvenuto.close();
			document.dispatchEvent(new CustomEvent('diari:inizia'));
			diario.querySelector('.foglio-titolo')?.focus();
		});
		benvenuto.showModal();
	}

	// Invio: si manda solo il racconto attivo. Se ci sono spazi vuoti prima si chiede (D09).
	// Il diario parte con fetch: se il salvataggio non riesce, la pagina (e gli altri profili) resta com'è
	const mancanti = document.querySelector('[data-mancanti]');
	const errore = diario.querySelector('[data-errore]');
	const erroreRete = errore?.dataset.rete ?? '';
	let daInviare = null;

	const mostraErrore = (messaggio) => {
		if (!errore) return;
		errore.textContent = messaggio;
		errore.hidden = false;
	};

	const invia = async (modulo) => {
		if (condividi) condividi.disabled = true;
		diario.setAttribute('aria-busy', 'true');
		try {
			const risposta = await fetch(diario.dataset.invio, {
				method: 'POST',
				body: new FormData(modulo),
				headers: { Accept: 'application/json' },
			});
			const dati = await risposta.json();
			if (!dati.ok) throw new Error(dati.errore);
			inviato = true;
			main.innerHTML = dati.html;
			scrollTo(0, 0);
			main.querySelector('[data-conferma]')?.focus();
		} catch (e) {
			mostraErrore(e instanceof SyntaxError || e instanceof TypeError || !e.message ? erroreRete : e.message);
		} finally {
			if (condividi) condividi.disabled = false;
			diario.removeAttribute('aria-busy');
		}
	};

	racconti.forEach((modulo) =>
		modulo.addEventListener('submit', (evento) => {
			evento.preventDefault();
			document.activeElement?.blur();
			if (errore) errore.hidden = true;
			const spazi = [...modulo.querySelectorAll('.spazio')];
			const vuoti = spazi.filter((s) => s.querySelector('textarea').value.trim() === '' && !s.querySelector('[data-codice]'));
			// Qualche spazio vuoto va bene: si chiede solo se ne manca più di un quinto
			if (vuoti.length > spazi.length / 5 && mancanti) {
				daInviare = modulo;
				const testo = mancanti.querySelector('[data-mancanti-testo]');
				testo.textContent = testo.dataset.modello.replace('{vuoti}', vuoti.length).replace('{totale}', spazi.length);
				mancanti.showModal();
				return;
			}
			invia(modulo);
		}),
	);

	mancanti?.querySelector('[data-mancanti-invia]').addEventListener('click', () => {
		mancanti.close();
		if (daInviare) invia(daInviare);
	});
	mancanti?.querySelector('[data-mancanti-torna]').addEventListener('click', () => {
		mancanti.close();
		const primo = [...(daInviare?.querySelectorAll('.spazio') ?? [])].find((s) => s.querySelector('textarea').value.trim() === '');
		primo?.querySelector('[data-testo]')?.focus();
	});

	// La barra d'invio è fissa e la sua altezza cambia (testo che va a capo, avvisi): il foglio lascia
	// sotto sempre lo spazio giusto per leggere le ultime righe
	const barra = diario.querySelector('.diario-invio');
	if (barra && 'ResizeObserver' in window) {
		new ResizeObserver(() => diario.style.setProperty('--diario-barra-vera', `${barra.offsetHeight}px`)).observe(barra);
	}

	// Avviso se si esce con un diario iniziato e non inviato (in qualunque profilo)
	addEventListener('beforeunload', (evento) => {
		const iniziato = racconti.some(
			(r) => [...r.querySelectorAll('textarea')].some((c) => c.value.trim() !== '') || r.querySelector('[data-codice]'),
		);
		if (iniziato && !inviato) evento.preventDefault();
	});
}
