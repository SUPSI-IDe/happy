// A01 · Archivio dei diari: i filtri si applicano appena cambiano (senza JavaScript c'è il bottone
// «Applica»); una sola tendina aperta alla volta, si chiude con Esc o toccando fuori.
const modulo = document.querySelector('[data-filtri]');

if (modulo) {
	const tendine = [...modulo.querySelectorAll('[data-tendina]')];

	modulo.addEventListener('change', (evento) => {
		if (evento.target.matches('input[type="checkbox"]')) {
			modulo.requestSubmit();
		}
	});

	// Una ricerca vuota non va nell'indirizzo (?q=)
	modulo.addEventListener('submit', () => {
		const cerca = modulo.querySelector('input[type="search"]');
		if (cerca && cerca.value.trim() === '') {
			cerca.disabled = true;
		}
	});

	// La ricerca svuotata con la ✕ del campo
	modulo.querySelector('input[type="search"]')?.addEventListener('search', (evento) => {
		if (evento.target.value === '') {
			modulo.requestSubmit();
		}
	});

	tendine.forEach((tendina) => {
		tendina.addEventListener('toggle', () => {
			if (tendina.open) {
				tendine.filter((altra) => altra !== tendina).forEach((altra) => { altra.open = false; });
			}
		});
	});

	document.addEventListener('click', (evento) => {
		tendine.forEach((tendina) => {
			if (tendina.open && !tendina.contains(evento.target)) {
				tendina.open = false;
			}
		});
	});

	document.addEventListener('keydown', (evento) => {
		if (evento.key !== 'Escape') {
			return;
		}
		const aperta = tendine.find((tendina) => tendina.open);
		if (aperta) {
			aperta.open = false;
			aperta.querySelector('summary').focus();
		}
	});
}
