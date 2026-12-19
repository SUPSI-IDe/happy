<?php

// Ora svizzera per le date scritte dal sito (l'invio dei diari): il server potrebbe essere in UTC
date_default_timezone_set('Europe/Zurich');

return [
	// Sito in italiano. Il pannello è in italiano.
	'languages' => false,
	'panel' => [
		'language' => 'it',
	],
	// Login: "Password dimenticata?" manda un codice per email. Dopo 30 tentativi si aspettano 10 minuti (non un'ora).
	// Contano anche le richieste del codice, e online tutti i visitatori sembrano lo stesso indirizzo di rete:
	// il limite vale per tutti insieme. Vedi docs/kirby.md, «Nessuno riesce a entrare»
	'auth' => [
		'methods' => ['password', 'password-reset'],
		'timeout' => 600,
		'trials'  => 30,
	],
	// Sul computer di sviluppo (localhost) si vedono gli errori; online no
	'debug' => in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true),
	// Le versioni ridotte delle immagini (snippet immagine): qualità 80, invisibile alla vista ma molto più leggera
	'thumbs' => [
		'quality' => 80,
	],
	'routes' => [
		// Le sezioni della home non sono pagine a sé: /home/ricerca (anche dall'anteprima del pannello) porta a /#ricerca
		[
			'pattern' => 'home/(:all)',
			'action'  => fn (string $percorso) => go(site()->url() . '/#' . explode('/', $percorso)[0]),
		],
	],
];
