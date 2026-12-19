<?php
/**
 * Il libretto dei Diaries, animato: segnaposto finché Laura non disegna l'animazione definitiva.
 * Quando entra nello schermo la copertina si apre, le pagine si scrivono e dal libro escono le note
 * musicali di Laura (ritagliate da note-fasi.webp) lungo la sua riga a matita; poi le note ondeggiano.
 * Senza JavaScript o con «riduci movimento» si vede direttamente il libro aperto con le note.
 * Disegno: tratto a matita e campiture ad acquerello (filtri SVG), colori della palette di HAPPY.
 * Usato nella sezione Diaries della home e nella testata dell'archivio. $classe: classe in più.
 */
$note = [
	// nome, x, y, larghezza, altezza, ritardo (s): da dove parte (la piega del libro, 260 170)
	['rosa', 146, 78, 46, 52, 0],
	['verde', 226, 22, 52, 60, 0.25],
	['arancione', 330, 66, 42, 56, 0.5],
	['blu', 398, 6, 58, 48, 0.75],
];
?>
<div class="libretto-contenitore <?= esc($classe ?? '', 'attr') ?>">
<svg class="libretto" viewBox="0 0 520 380" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
	<defs>
		<filter id="libretto-matita" x="-5%" y="-5%" width="110%" height="110%">
			<feTurbulence type="fractalNoise" baseFrequency="0.04" numOctaves="2" seed="4" result="rumore"/>
			<feDisplacementMap in="SourceGraphic" in2="rumore" scale="2.6" xChannelSelector="R" yChannelSelector="G"/>
		</filter>
		<filter id="libretto-acquerello" x="-5%" y="-5%" width="110%" height="110%">
			<feTurbulence type="fractalNoise" baseFrequency="0.035" numOctaves="3" seed="9" result="carta"/>
			<feColorMatrix in="carta" type="matrix" values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 0.45 0.68" result="velatura"/>
			<feComposite in="SourceGraphic" in2="velatura" operator="in" result="colore"/>
			<feDisplacementMap in="colore" in2="carta" scale="7" xChannelSelector="R" yChannelSelector="G"/>
		</filter>
	</defs>

	<!-- Ombra sotto il libro -->
	<ellipse cx="262" cy="362" rx="228" ry="11" fill="#2b2b2b" opacity="0.09" filter="url(#libretto-acquerello)"/>

	<!-- Metà destra: copertina dietro e pagine -->
	<path d="M262 166 H488 Q498 166 498 176 V350 Q498 360 488 360 H262 Z" fill="#4ea185" filter="url(#libretto-acquerello)"/>
	<path d="M262 360 C330 346 420 346 490 356" fill="none" stroke="#c9c5bd" stroke-width="1.5" filter="url(#libretto-matita)"/>
	<path d="M260 176 C322 161 410 161 484 173 V347 C410 335 322 335 260 351 Z" fill="#fffdf8" stroke="#6b6b6b" stroke-width="1.4" stroke-linejoin="round" filter="url(#libretto-matita)"/>
	<g fill="none" stroke="#e6e1d8" stroke-width="1.3">
		<path d="M282 212 C340 204 410 204 462 210"/>
		<path d="M282 238 C340 230 410 230 462 236"/>
		<path d="M282 264 C340 256 410 256 462 262"/>
		<path d="M282 290 C340 282 410 282 462 288"/>
		<path d="M282 316 C340 308 410 308 462 314"/>
	</g>
	<!-- Un acquerello sulla pagina (come le illustrazioni inserite) e la scrittura -->
	<path d="M290 246 C292 236 318 234 326 240 C334 246 332 266 322 270 C310 274 292 270 290 262 Z" fill="#f6c9df" filter="url(#libretto-acquerello)"/>
	<image href="<?= url('assets/images/nota-rosa.webp') ?>" x="296" y="238" width="26" height="30"/>
	<g class="libretto-scrittura" fill="none" stroke="#2f6f5a" stroke-width="2" stroke-linecap="round" filter="url(#libretto-matita)">
		<path pathLength="1" d="M286 206 C312 200 340 210 368 204 C392 199 418 208 446 202"/>
		<path pathLength="1" d="M340 258 C362 252 386 262 414 256 C428 253 440 258 452 254"/>
		<path pathLength="1" d="M286 284 C318 278 350 288 382 282"/>
		<path pathLength="1" d="M286 310 C306 305 326 314 350 308"/>
	</g>

	<!-- Metà sinistra: si apre con la copertina -->
	<g class="libretto-sinistra">
		<path d="M258 166 H32 Q22 166 22 176 V350 Q22 360 32 360 H258 Z" fill="#4ea185" filter="url(#libretto-acquerello)"/>
		<path d="M258 360 C190 346 100 346 30 356" fill="none" stroke="#c9c5bd" stroke-width="1.5" filter="url(#libretto-matita)"/>
		<path d="M260 176 C198 161 110 161 36 173 V347 C110 335 198 335 260 351 Z" fill="#fffdf8" stroke="#6b6b6b" stroke-width="1.4" stroke-linejoin="round" filter="url(#libretto-matita)"/>
		<g fill="none" stroke="#e6e1d8" stroke-width="1.3">
			<path d="M58 210 C110 204 180 204 238 212"/>
			<path d="M58 236 C110 230 180 230 238 238"/>
			<path d="M58 262 C110 256 180 256 238 264"/>
			<path d="M58 288 C110 282 180 282 238 290"/>
			<path d="M58 314 C110 308 180 308 238 316"/>
		</g>
		<text class="libretto-caro" x="60" y="200" font-size="19" fill="#2f6f5a">Caro diario,</text>
		<g class="libretto-scrittura" fill="none" stroke="#2f6f5a" stroke-width="2" stroke-linecap="round" filter="url(#libretto-matita)">
			<path pathLength="1" d="M60 230 C90 224 122 234 152 228 C176 223 204 232 230 226"/>
			<path pathLength="1" d="M60 256 C88 250 112 260 142 254 C160 250 176 256 196 252"/>
			<path pathLength="1" d="M60 282 C92 276 126 286 160 280 C186 276 208 284 228 278"/>
			<path pathLength="1" d="M60 308 C84 303 108 312 132 306"/>
		</g>
		<!-- Il segnalibro -->
		<path d="M214 164 V196 L222 188 L230 196 V164" fill="#e06a1a" opacity="0.85" filter="url(#libretto-acquerello)"/>
	</g>

	<!-- La piega -->
	<path d="M260 172 V354" stroke="#2f6f5a" stroke-width="2" stroke-linecap="round" filter="url(#libretto-matita)"/>

	<!-- La riga a matita da cui escono le note -->
	<path class="libretto-riga" pathLength="1" d="M258 170 C236 146 178 150 176 118 C174 86 220 70 250 78 C282 86 300 110 336 104 C372 98 380 60 404 44 C420 34 444 32 458 44" fill="none" stroke="#9fb0bb" stroke-width="2.2" stroke-linecap="round" filter="url(#libretto-matita)"/>

	<?php foreach ($note as [$nome, $x, $y, $larghezza, $altezza, $ritardo]): ?>
		<image class="libretto-nota" href="<?= url('assets/images/nota-' . $nome . '.webp') ?>" x="<?= $x ?>" y="<?= $y ?>" width="<?= $larghezza ?>" height="<?= $altezza ?>" style="--da-x: <?= 260 - ($x + $larghezza / 2) ?>px; --da-y: <?= 170 - ($y + $altezza / 2) ?>px; --ritardo: <?= $ritardo ?>s"/>
	<?php endforeach ?>

	<!-- Copertina: chiusa sulla metà destra, si apre girando sulla piega -->
	<g class="libretto-copertina">
		<path d="M262 164 H486 Q498 164 498 176 V352 Q498 362 486 362 H262 Z" fill="#4ea185" filter="url(#libretto-acquerello)"/>
		<path d="M262 164 H486 Q498 164 498 176 V352 Q498 362 486 362 H262" fill="none" stroke="#2f6f5a" stroke-width="1.6" filter="url(#libretto-matita)"/>
		<path d="M298 226 H462 V290 H298 Z" fill="#fffdf8" filter="url(#libretto-acquerello)"/>
		<text class="libretto-titolo" x="380" y="270" font-size="34" fill="#2f6f5a" text-anchor="middle">Diaries</text>
		<path d="M476 164 V362" stroke="#2f6f5a" stroke-width="3" opacity="0.7" filter="url(#libretto-matita)"/>
		<image href="<?= url('assets/images/nota-rosa.webp') ?>" x="306" y="304" width="26" height="30"/>
		<image href="<?= url('assets/images/nota-blu.webp') ?>" x="424" y="186" width="32" height="27"/>
	</g>
</svg>
<script>
	// Parte quando il libretto entra nello schermo (una volta sola)
	(() => {
		const libretto = document.currentScript.previousElementSibling;
		if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		libretto.classList.add('is-pronto');
		new IntersectionObserver((voci, osservatore) => {
			if (!voci[0].isIntersecting) return;
			libretto.classList.add('is-visibile');
			osservatore.disconnect();
		}, { threshold: 0.35 }).observe(libretto);
	})();
</script>
</div>
