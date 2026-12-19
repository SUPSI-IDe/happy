<?php
/**
 * Il racconto di un profilo come testo da completare (S1). Le frasi sono testo, gli spazi sono un solo
 * elemento inline che va a capo con il resto: dentro, le illustrazioni inserite, il testo (la risposta,
 * o vuoto: la domanda si legge da data-domanda) e, senza JavaScript, un campo di testo vero.
 * «A capo» chiude il paragrafo. La punteggiatura che segue uno spazio gli si attacca senza spazio prima.
 * Uso: snippet('diari/racconto', ['racconto' => $pagina])
 */
$paragrafi = [[]];
foreach ($racconto->racconto()->toBlocks() as $blocco) {
	if ($blocco->type() === 'acapo') {
		$paragrafi[] = [];
		continue;
	}
	$paragrafi[array_key_last($paragrafi)][] = $blocco;
}
$profilo = $racconto->slug();
?>
<?php foreach (array_filter($paragrafi) as $blocchi): ?>
	<p class="racconto-paragrafo"><?php
		foreach ($blocchi as $i => $blocco) {
			$prima = $i === 0 ? '' : ' ';
			if ($blocco->type() === 'frase') {
				$testo = $blocco->testo()->value() ?? '';
				// La punteggiatura si attacca a ciò che la precede
				if (preg_match('/^[,.;:!?…)]/u', $testo)) {
					$prima = '';
				}
				echo $prima . esc($testo);
				continue;
			}
			$codice = $blocco->codice()->value();
			$domanda = $blocco->domanda()->value() ?? '';
			$id = 'spazio-' . $profilo . '-' . $codice;
			echo $prima;
			?><span class="spazio" data-spazio="<?= esc($codice, 'attr') ?>"><span class="spazio-elementi" data-elementi></span><span class="spazio-testo" data-testo data-domanda="<?= esc($domanda, 'attr') ?>"></span><label class="spazio-campo" for="<?= esc($id, 'attr') ?>"><span class="solo-screen-reader"><?= esc($domanda) ?></span><textarea id="<?= esc($id, 'attr') ?>" name="risposte[<?= esc($codice, 'attr') ?>]" rows="2" maxlength="3000" placeholder="<?= esc($domanda, 'attr') ?>"></textarea></label></span><?php
		}
	?></p>
<?php endforeach ?>
