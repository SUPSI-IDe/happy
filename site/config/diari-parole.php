<?php
/**
 * Diaries · parole che propongono i filtri dell'archivio all'arrivo di un diario (docs/diaries.md,
 * «Filtri dell'archivio: proposte automatiche»). Si cercano solo nelle risposte, come parole intere.
 * Sono solo proposte: il team toglie o aggiunge le spunte quando legge il diario.
 *
 * - corpo, luogo: voce => forme. La voce è una parola del nome di uno slot (Panel › Diaries ›
 *   Illustrazioni): «braccio» va allo slot «Braccio / gomito». Se nessuno slot ha quella parola nel
 *   nome, la voce non viene proposta.
 * - strumento: codice => [nome, forme]. È anche l'elenco delle voci del filtro Strumento.
 * - esclusi: modi di dire che non parlano del corpo o di un luogo; si tolgono prima di cercare.
 * Tutto in minuscolo. Per aggiungere una parola basta scriverla nella lista giusta.
 */
return [
	'corpo' => [
		'mano'     => ['mano', 'mani', 'dito', 'dita', 'polso', 'polsi', 'palmo', 'pollice', 'pollici', 'nocca', 'nocche', 'falange', 'falangi', 'indice', 'mignolo', 'anulare', 'tendinite'],
		'braccio'  => ['braccio', 'braccia', 'avambraccio', 'avambracci', 'gomito', 'gomiti', 'bicipite', 'tricipite'],
		'spalla'   => ['spalla', 'spalle', 'scapola', 'scapole'],
		'collo'    => ['collo', 'cervicale', 'cervicali', 'nuca', 'torcicollo'],
		'schiena'  => ['schiena', 'lombare', 'lombari', 'dorso', 'dorsale', 'mal di schiena', 'colonna vertebrale', 'lombalgia'],
		'pancia'   => ['pancia', 'addome', 'addominali', 'stomaco', 'diaframma'],
		'gamba'    => ['gamba', 'gambe', 'ginocchio', 'ginocchia', 'coscia', 'cosce', 'polpaccio', 'polpacci'],
		'piede'    => ['piede', 'piedi', 'caviglia', 'caviglie', 'tallone', 'talloni'],
	],
	'luogo' => [
		'scuola'            => ['scuola', 'scuole', 'aula', 'liceo', 'scuola media', 'scuole medie', 'elementari'],
		'conservatorio'     => ['conservatorio', 'scuola di musica', 'classe di musica', 'accademia', 'lezione', 'lezioni', 'lezione di musica'],
		'casa'              => ['casa', 'cameretta', 'camera mia', 'in camera', 'salotto', 'soggiorno'],
		'natura'            => ['parco', 'giardino', 'bosco', 'montagna', 'mare', 'spiaggia', 'natura', 'all\'aperto', 'lago'],
		'palco'             => ['palco', 'palcoscenico', 'concerto', 'concerti', 'saggio', 'saggi', 'esibizione', 'esibizioni', 'teatro', 'auditorium', 'audizione', 'audizioni', 'esame', 'esami', 'concorso', 'concorsi'],
		'studio del medico' => ['medico', 'dottore', 'dottoressa', 'fisioterapista', 'fisioterapia', 'ospedale', 'ambulatorio', 'pronto soccorso', 'studio medico', 'ortopedico'],
	],
	'strumento' => [
		'pianoforte'   => ['Pianoforte', ['pianoforte', 'piano', 'pianoforti']],
		'tastiera'     => ['Tastiera', ['tastiera', 'tastiere', 'synth', 'sintetizzatore']],
		'organo'       => ['Organo', ['organo']],
		'fisarmonica'  => ['Fisarmonica', ['fisarmonica']],
		'violino'      => ['Violino', ['violino', 'violini']],
		'viola'        => ['Viola', ['viola']],
		'violoncello'  => ['Violoncello', ['violoncello', 'violoncelli', 'cello']],
		'contrabbasso' => ['Contrabbasso', ['contrabbasso']],
		'chitarra'     => ['Chitarra', ['chitarra', 'chitarre', 'chitarra elettrica', 'chitarra classica']],
		'basso'        => ['Basso elettrico', ['basso elettrico', 'basso']],
		'arpa'         => ['Arpa', ['arpa']],
		'ukulele'      => ['Ukulele', ['ukulele']],
		'mandolino'    => ['Mandolino', ['mandolino']],
		'flauto'       => ['Flauto', ['flauto', 'flauto traverso', 'flauto dolce', 'ottavino']],
		'clarinetto'   => ['Clarinetto', ['clarinetto']],
		'oboe'         => ['Oboe', ['oboe']],
		'fagotto'      => ['Fagotto', ['fagotto']],
		'sassofono'    => ['Sassofono', ['sassofono', 'sax']],
		'tromba'       => ['Tromba', ['tromba', 'trombe']],
		'trombone'     => ['Trombone', ['trombone']],
		'corno'        => ['Corno', ['corno']],
		'tuba'         => ['Tuba', ['tuba', 'eufonio']],
		'percussioni'  => ['Batteria e percussioni', ['batteria', 'percussioni', 'timpani', 'marimba', 'xilofono', 'vibrafono']],
		'voce'         => ['Voce e canto', ['voce', 'canto', 'canta', 'canto lirico', 'coro']],
	],
	'esclusi' => [
		'alle spalle', 'voltare le spalle', 'sulle spalle', 'dare una mano', 'dato una mano', 'darmi una mano',
		'dargli una mano', 'darle una mano', 'una mano a', 'a mano a mano', 'man mano', 'di mano in mano',
		'fuori mano', 'alla mano', 'sotto mano', 'a portata di mano', 'mano libera', 'braccio di ferro',
		'a braccia aperte', 'in gamba', 'a piedi', 'in piedi', 'prendere piede', 'mettere piede',
		'con i piedi per terra', 'a rotta di collo', 'fino al collo', 'casa discografica', 'fuori casa',
		'di casa in casa', 'mare di', 'un mare di',
	],
];
