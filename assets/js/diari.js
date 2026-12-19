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
	const condividi = diario.querySelector('[data-condividi]');
	const racconti = [...diario.querySelectorAll('[data-racconto]')];
	let inviato = false;

	// Un editor di solo testo dove il browser lo sa fare, altrimenti contenteditable normale
	const prova = document.createElement('span');
	prova.contentEditable = 'plaintext-only';
	const modo = prova.contentEditable === 'plaintext-only' ? 'plaintext-only' : 'true';

	const pulisci = (testo) => testo.replace(/\s+/g, ' ').trim();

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

		testo.addEventListener('focus', () => (prima = testo.textContent));
		testo.addEventListener('blur', salva);
		testo.addEventListener('input', () => (campo.value = testo.textContent));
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
		condividi?.setAttribute('form', racconto.id);
		const indirizzo = new URL(location.href);
		indirizzo.searchParams.set('profilo', profilo);
		indirizzo.searchParams.set('inizia', '1');
		history.replaceState(null, '', indirizzo);
	};

	tendina?.addEventListener('change', () => mostra(tendina.value));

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
			const vuoti = spazi.filter((s) => s.querySelector('textarea').value.trim() === '' && !s.querySelector('[data-elementi] *'));
			if (vuoti.length > 0 && mancanti) {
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
			(r) => [...r.querySelectorAll('textarea')].some((c) => c.value.trim() !== '') || r.querySelector('[data-elementi] *'),
		);
		if (iniziato && !inviato) evento.preventDefault();
	});
}
