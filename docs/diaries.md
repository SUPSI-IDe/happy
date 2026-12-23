# Diaries

Il modulo per raccogliere esperienze legate al dolore quando si suona. Non è un questionario: è un racconto in prima persona con degli spazi da completare (es. "Mi ricordo di una volta in cui stavo ___, mi trovavo ___ con ___…"). Ogni spazio mostra la sua domanda finché non si scrive la risposta; alla fine c'è un "P.S." aperto. I diari servono a preparare i workshop con insegnanti e fisioterapisti; quelli che il team pubblica diventano un archivio di storie sul sito.

Questo documento raccoglie le decisioni definitive (19 dicembre 2026), che sostituiscono la proposta del 17 novembre (niente suoni, niente spazi obbligatori, quattro profili invece di tre). Si legge insieme ad `AGENTS.md`, `docs/architecture.md`, `docs/ontology.md` e `docs/kirby.md`. Quando un passo del percorso è fatto, i dettagli definitivi passano in quei documenti e qui si spunta il passo.

**Design:** Figma "HAPPY – Sito", pagina **"Stories - v8 · sviluppo"**. È l'unico riferimento: le pagine v5, v6 e il prototipo HTML non valgono più. Le didascalie sopra o sotto ogni frame sono specifiche.

| Frame | Contenuto |
|---|---|
| D01–D10 | Flusso desktop: benvenuto, istruzioni, diario vuoto, scrittura, illustrazioni, trascinamento, «tocca e inserisci», cambio profilo, invio con risposte mancanti, diario inviato |
| M01–M05 | Mobile: diario, pannello illustrazioni, inserimento, illustrazione inserita, scrittura |
| P01–P03 | Gli altri tre profili, con i testi confermati |
| S1 · S2 · S3 | Specifiche: spazi su più righe; slot delle illustrazioni; dal diario ricevuto alla card pubblicata |
| H01–H02 | Sezione Diaries della home, senza diari e con gli ultimi 3 |
| A01 · A02 | Archivio dei diari; pagina di un diario pubblicato |
| PR01 · AC01 | Informativa sulla privacy; dichiarazione di accessibilità |

**Testi dei racconti:** template del 18 novembre approvato dal cliente, nella versione corretta del Figma (D03–D05 per il Musicista, P01–P03 per gli altri profili). Il PDF del template resta solo in locale: i testi vivono nei contenuti del sito e nel Panel.

## Vincoli

- **Manutenzione minima:** nessun compito manuale ricorrente. Il team fa una sola azione: legge il diario, corregge se serve, pubblica. Card, archivio, filtri, conteggi ed export si aggiornano da soli.
- **Testi nel Panel:** racconti, domande, testi dell'interfaccia, home, archivio, privacy e accessibilità sono contenuti modificabili, mai scritti nel codice.
- **Anonimo:** niente nome, email, IP, cookie o analytics. Anti-spam senza cookie. I diari arrivano come bozze nel Panel.
- **I diari non vanno mai su Git** (la repository è pubblica), né le bozze né quelli pubblicati.
- **Server SUPSI:** PHP cgi-fcgi, niente ffmpeg; i file PHP diretti non vengono eseguiti, tutto passa da Kirby (rotte e controller). Il server reimposta a volte i permessi delle cartelle (`conf/setperm.local.d/sample.cfg`, vedi `docs/kirby.md`): se un diario non si può scrivere, chi lo sta inviando vede un messaggio chiaro e non perde le risposte.
- **Accessibilità WCAG 2.1 AA:** misure in rem; testo largo al massimo circa 37.5rem (600 px) fuori dal foglio del diario; alternativa al trascinamento; bersagli tattili ≥ 2.75rem; contrasto AA (le domande colorate sono in grassetto a 1.25rem, quindi "testo grande": basta 3:1, da verificare su ogni colore e sul fondo dell'hover); `prefers-reduced-motion`.
- **Niente caricamento di file da parte di chi scrive, niente suoni.** Icone (spunta, chiudi, frecce) in SVG.

## Struttura delle pagine

```
content/
├── diaries/                    «Diaries» = archivio (A01, /diaries). Testi dell'archivio, slot delle illustrazioni.
│   │                           Resta in BOZZA finché la privacy non ha il testo: finché è in bozza
│   │                           non c'è niente dei Diaries sul sito (né sezione in home, né voce nel menu)
│   │                           e la cartella sta in content/_drafts/diaries/ (Kirby la sposta da solo).
│   ├── racconta/               compilazione (D01–D10, /diaries/racconta): testi dell'interfaccia
│   │   ├── 1_musicista/        racconto
│   │   ├── 2_insegnante/       racconto
│   │   ├── 3_genitore/         racconto
│   │   └── 4_professionista/   racconto
│   ├── _drafts/musicista-4/    diario ricevuto, in bozza            ← .gitignore
│   └── musicista-4/            diario pubblicato (A02, /diaries/musicista-4)  ← .gitignore
├── home/N_diaries/             sezione della home (H01/H02), voce di menu «Diaries» → porta all'archivio
├── privacy/                    PR01, pagina di servizio, fuori dalla nav, link nel piè di pagina
└── accessibilita/              AC01, pagina di servizio, fuori dalla nav, link nel piè di pagina
                                (anche queste due partono in bozza, in content/_drafts/)
```

- **Un solo interruttore:** la pagina Diaries. In bozza, la sezione della home e la voce del menu non compaiono e `/diaries/…` non risponde. Il team la pubblica quando l'informativa sulla privacy ha il testo di Cinzia.
- **I diari sono figli dell'archivio:** così la pagina di un diario pubblicato ha l'indirizzo `/diaries/musicista-4` senza regole speciali. Il titolo è il profilo con un numero progressivo per profilo («Musicista #4», campo nascosto `numero`: si riparte dal più alto già usato, bozze comprese), mai un dato personale.
- **Pubblicare = stato «Pubblicato» di Kirby** (nel blueprint del diario gli stati sono solo *Bozza* e *Pubblicato*, cioè `unlisted`: niente numeri davanti alla cartella). Per togliere un diario dal sito lo si rimette in bozza.
- **Git:** `.gitignore` esclude `/content/**/diaries/_drafts/` e `/content/**/diaries/d-*/`: vale sia con la pagina Diaries in bozza (`content/_drafts/diaries/`) sia pubblicata (`content/diaries/`).
- **Le illustrazioni degli slot** sono file della pagina Diaries (`persona-01.png` … `corpo-09.png`, modello `illustrazione-diario`). Quelle di partenza sono segnaposto ritagliati dalle risorse del Figma: il team le sostituisce dal pannello («Sostituisci» tiene lo stesso nome).
- **Un solo link da mandare a tutti:** `/diaries/racconta`. Con `?profilo=genitore` il benvenuto ha già quel profilo selezionato.

## Profili

| Profilo | Colore (token) | Racconto |
|---|---|---|
| Musicista | `--color-verde-salvia` | «Caro diario, ho ___ e suono ___, da ___. Mi ricordo di una volta…» |
| Insegnante musicista | `--color-rosa-insegnanti` | «Mi ricordo di una volta in cui un mio studente / una mia studentessa di ___…» |
| Genitore | `--color-arancione-famiglie` | «Mia figlia / mio figlio suona ___, da ___…» |
| Professionista della salute | `--color-blu-professionisti` | «Mi ricordo di un caso in cui ho seguito un musicista di ___…» |

Il colore del profilo attivo colora nav, domande, pennellata, bottoni e tile selezionate. Un racconto per profilo, modificabile dal Panel. Ogni racconto si apre con «Caro diario,» (il titolo del foglio, l'unico `h1`) e finisce con «P.S. ___».

**Testi:** quelli del Figma, che rispetto al PDF hanno solo questi ritocchi: P.S. finale («Altro che vorrei raccontare…») in tutti i profili; «Mio figlia/o suona» → «Mia figlia / mio figlio suona»; nelle domande niente numeri, maiuscola iniziale e punto di domanda; forme inclusive dove servono («fermata/o», «rivolta/o»). I significati non cambiano.

## Tipi di contenuto

### Diaries — archivio (`diaries.yml`)

- **Archivio:** titolo, testo d'apertura, bottone «Racconta la tua storia», etichette dei filtri, «Cerca nelle storie», «Mostra altri diari», riga per l'archivio vuoto.
- **Illustrazioni (S2):** tre gruppi, **Persone**, **Luoghi**, **Parti del corpo**, ognuno con **9 slot fissi** (non si aggiungono, non si tolgono, non si riordinano). Ogni slot ha:
  - **codice** fisso, legato allo slot e non all'immagine (`persona-01` … `corpo-09`), in sola lettura;
  - **immagine** (PNG o SVG con sfondo trasparente), caricabile anche dalla Redazione;
  - **nome**: testo alternativo e tooltip, e voce dei filtri dell'archivio;
  - interruttore **Attivo**.
- Uno slot spento o senza immagine non compare e le tile restanti si ricompattano; un gruppo senza slot attivi sparisce con il suo titolo; senza nessuna illustrazione attiva sparisce tutta la sezione (e le istruzioni saltano il punto 2, su mobile sparisce il bottone «Illustrazioni»). Le tile seguono l'ordine degli slot.
- Se serve un soggetto diverso, si usa uno slot libero e si spegne il vecchio: così i diari già raccolti restano coerenti.

**Contenuto iniziale degli slot** (nomi dalla lista del PDF; tutti con un'immagine segnaposto; **attivi solo quelli con un disegno vero**, in grassetto):

| | Persone | Luoghi | Parti del corpo |
|---|---|---|---|
| 01 | **Genitore** | Scuola / classe | **Mano** |
| 02 | **Professionista della salute** | **Conservatorio / classe di musica** | **Braccio / gomito** |
| 03 | **Insegnante** | **Casa / cameretta** | Spalla |
| 04 | Amici / compagni di classe | Natura / spazio ricreativo | **Collo** |
| 05 | Animale domestico | Palco / esibizioni | **Schiena** |
| 06 | Altri familiari (fratelli, nonni) | Studio del medico | Pancia / addominali |
| 07 | Colleghi di lavoro | Da definire | **Gamba** |
| 08 | Da definire | Da definire | Piede |
| 09 | Da definire | Da definire | Da definire |

Le immagini iniziali vengono dal Figma (disegni di Laura e aggiunte provvisorie): sono tutte segnaposto, il team le sostituisce dal Panel.

### Racconta — compilazione (`racconta.yml`)

Testi dell'interfaccia: benvenuto (D01: titolo, testo, domanda sul profilo, «Inizia il tuo diario», frase sull'anonimato, «Esplora il progetto»), le 4 istruzioni (D02) e «Ho capito, iniziamo», «Rivedi le istruzioni», testo della colonna delle illustrazioni, avviso di «tocca e inserisci», barra d'invio (bottone e frase privacy), popup D09 (titolo, testo con il conteggio, «Condividi comunque», «Torna al diario»), conferma D10 (titolo, frase, «Torna alla home»), messaggio di errore se il salvataggio non riesce. Il link all'informativa è un campo che seleziona la pagina, non un URL.

### Racconto (`racconto.yml`, uno per profilo)

- **Nome del profilo** («Musicista»), **colore** (uno dei 4 token), **illustrazione del profilo** (per le card dei diari senza illustrazioni).
- **Racconto:** campo `blocks` con due tipi di blocco, **Frase** e **Spazio**, in sequenza.

| Blocco | Campi |
|---|---|
| **Frase** | testo; interruttore «La card parte da qui» (la card usa il racconto da questa frase in poi, es. da «Mi ricordo di una volta…») |
| **Spazio** | **codice** (identificativo fisso, unico nel racconto, *non si cambia dopo l'inizio della raccolta*); **domanda**; **proponi filtri da questa risposta** (parte del corpo / luogo / strumento); interruttore **«Soluzione»** (se ha una risposta, la card mostra «ha trovato una soluzione») |

I campi della proposta del 17 novembre *blocco*, *lunghezza*, *accetta elementi* e *obbligatorio* non servono più: ogni spazio accetta illustrazioni e nessuno è obbligatorio.

### Diario (`diario.yml`)

| Campo | Contenuto | Nel Panel |
|---|---|---|
| `profilo` | musicista / insegnante / genitore / professionista | sola lettura |
| `inviato` | giorno di invio, senza ora (meno dati, più anonimato) | sola lettura |
| `pubblicato` | mese della prima pubblicazione (lo scrive un hook) | sola lettura |
| `versione` | data dell'ultima modifica del racconto al momento dell'invio | sola lettura |
| `risposte` | righe *spazio · domanda · testo* (la domanda è copiata all'invio) | testo correggibile, il resto bloccato |
| `elementi` | righe *spazio · tipo · codice · ordine* | sola lettura |
| `frase_card` | facoltativa; se vuota la card usa l'inizio del racconto, tagliato a circa 160 caratteri | modificabile |
| `corpo` · `luogo` · `strumento` | campi a spunta per i filtri (voci = nomi degli slot; strumenti da un elenco) | modificabili, precompilati all'arrivo |

Sopra i campi, il **diario leggibile** (il racconto con le risposte al loro posto) e, accanto a ogni spunta proposta, **la frase da cui viene**. Il diario leggibile si genera al momento dai campi, quindi segue le correzioni.

### Sezione Diaries della home (`sezione-diaries.yml`, snippet `sezioni/sezione-diaries`)

Titolo, voce di menu, testo, bottone «Racconta la tua storia» con la nota («anonimo · circa 10 minuti»), riga senza diari, «Leggi tutti i diari», illustrazione del diario. **H01** se non c'è nessun diario pubblicato (al posto delle card una riga, niente «Leggi tutti i diari»), **H02** con gli ultimi 3 pubblicati (1 o 2: fila centrata). La voce di menu porta all'archivio, non a un'ancora, ed è sottolineata nelle pagine dei Diaries. Se la pagina Diaries è in bozza, sezione e voce di menu non compaiono (e la home non carica `diari.css`). Il contenuto della sezione è in `content/home/_drafts/diaries`: arriva in bozza, si pubblica dal Panel (Home › Sezioni) e si sposta nell'ordine voluto.

### Pagina di servizio (`servizio.yml`)

Il link nel piè di pagina compare da solo quando la pagina è pubblicata, con il «Nome nel piè di pagina» (vuoto: il titolo). Le voci di Sito › Piè di pagina senza indirizzo erano segnaposto: spariscono appena c'è una pagina di servizio pubblicata.


Titolo, data di aggiornamento, sezioni (titolo e testo), con testi segnaposto. Due pagine: **Informativa sulla privacy** (PR01, testo di Cinzia) e **Dichiarazione di accessibilità** (AC01, testo nostro: solo ciò che è verificato, meglio «parzialmente conforme» di una conformità non controllata). Fuori dalla nav; link nel piè di pagina (Sito › Piè di pagina: alle voci «Informativa privacy» e «Accessibilità» va aggiunto il link alla pagina, quando è pubblicata). L'informativa è linkata anche da benvenuto, barra d'invio e popup.

## Compilazione

### Layout

- **Desktop (D03):** colonna sinistra con profilo (tendina), «Rivedi le istruzioni» e illustrazioni (3 gruppi, tile 60 px); a destra il foglio; in basso la barra d'invio fissa con «Condividi il tuo diario» e la frase privacy.
- **Mobile (M01):** profilo in una barra sotto la nav con «Istruzioni» a destra; foglio a tutta larghezza (testo 20/40); in basso, fissa, «Illustrazioni» e «Condividi il tuo diario». La barra si nasconde quando la tastiera è aperta.

### Benvenuto, istruzioni, profili

- **D01:** finestra sopra il diario appena si arriva, con i 4 profili (il colore cambia subito, anche nella nav). Non si chiude cliccando fuori: si sceglie e si preme «Inizia il tuo diario».
- **D02:** le istruzioni compaiono da sole, una alla volta, in ordine (1 profilo → 2 illustrazioni → 3 domande → 4 invio, circa 0,3 s l'una dall'altra, senza animazione con `prefers-reduced-motion`). Senza illustrazioni attive si salta il punto 2. «Ho capito, iniziamo», un clic ovunque o Esc le chiudono; si riaprono da «Rivedi le istruzioni».
- **Tendina del profilo:** con JavaScript è disegnata (bottone con il nome, che va a capo se lungo, ed elenco `listbox` con il pallino del colore di ogni profilo; frecce, Home/Fine, Invio, Esc). L'elenco è fisso sullo schermo sotto il bottone, perché la colonna scorre. Senza JavaScript resta il `<select>` con «Cambia».
- **D08:** la tendina cambia subito racconto e colore. Le risposte restano salvate per ogni profilo finché la pagina è aperta (in memoria, niente cookie né archiviazione del browser); **si invia solo il profilo attivo**.
- **Avviso del browser** (`beforeunload`) se si esce con un diario iniziato e non inviato.

### Spazi (S1)

- Ogni spazio è **un solo elemento inline** che contiene le eventuali illustrazioni e poi la domanda o la risposta: va a capo come il resto del testo.
- Stati: **domanda** (testo vero, grassetto, colore del profilo, pennellata sotto ogni riga); **hover** (fondo leggero su tutte le righe della domanda, cursore di testo, niente ingrandimenti); **scrittura** (D04: clic o Invio, campo con bordo del colore del profilo e la domanda come etichetta scura sopra; Invio o clic fuori salvano, Esc annulla; vuoto torna la domanda); **risposta** (nera, grassetto, senza sottolineatura, nessun limite di righe); **zona di rilascio** (un riquadro tratteggiato per ogni riga).
- Sfondo, bordo e pennellata si ripetono su ogni riga con `box-decoration-break: clone`, **senza JavaScript per calcolare le righe**.
- **Mobile (M05):** toccando una domanda si apre la tastiera; il foglio scorre per tenerla visibile; sopra la tastiera la domanda resta leggibile con «Fatto».
- **Senza JavaScript:** gli spazi sono normali campi di testo e il diario si invia lo stesso (un profilo alla volta, scelto con dei link); le illustrazioni richiedono JavaScript.

### Illustrazioni

- **Desktop:** trascinamento (D06: durante il trascinamento tutti gli spazi hanno un contorno tratteggiato leggero; quello sotto il cursore si evidenzia riga per riga; la tile di partenza resta attenuata) **e** «tocca e inserisci» (D07), uguale per mouse, touch e tastiera: si sceglie la tile (resta selezionata), tutti gli spazi si contornano, un avviso in basso dice cosa fare, clic o Invio su uno spazio la inserisce; Esc o un nuovo clic sulla tile annullano.
- **Mobile:** solo «tocca e inserisci». «Illustrazioni» apre un pannello dal basso (`<dialog>`, M02) con le schede Persone, Luoghi, Parti del corpo (griglie 3×3, tile 96 px; si chiude con ✕, toccando fuori o trascinando giù la maniglia). Scelta un'illustrazione il pannello si chiude e la barra in basso diventa scura con l'illustrazione e «Annulla» (M03).
- L'illustrazione entra **all'inizio o alla fine della risposta**: dalla parte più vicina al punto in cui si lascia o si tocca (da tastiera e negli spazi ancora vuoti all'inizio). Alta quanto la riga. **Massimo 3 elementi per spazio.** ⇄ la sposta dall'altra parte, ✕ la toglie (hover o fuoco su desktop, sempre visibili sugli schermi touch, M04). Nel diario salvato ogni illustrazione ha `posizione: inizio | fine`.

### Invio

- **Nessun minimo obbligatorio.** Se più di un quinto degli spazi è vuoto (per esempio più di 3 su 16), popup D09 con il conteggio del profilo attivo («Hai lasciato vuoti 7 spazi su 16»): «Condividi comunque» o «Torna al diario». Se è tutto compilato si invia subito.
- **D10:** pagina di conferma con il diario in sola lettura (spazi vuoti come «—», illustrazioni al loro posto) e «Torna alla home».
- **Se il salvataggio non riesce** (cartella non scrivibile o altro errore): messaggio chiaro sopra il bottone, le risposte restano nella pagina, si può riprovare. Nel log di PHP finisce solo il tipo di errore, mai il testo del diario. Un diario del tutto vuoto non si salva («completa almeno uno spazio»).
- **Con JavaScript** l'invio passa da `/diaries/racconta.json` (fetch): la conferma sostituisce il foglio senza ricaricare, e se qualcosa va storto la pagina resta com'è, anche negli altri profili. **Senza JavaScript** il modulo si invia normalmente a `/diaries/racconta` e torna con la conferma o con le risposte al loro posto e il messaggio.

## Dati

### Come si salva un diario

```yaml
Risposte:
- spazio: dove-luogo
  domanda: Dove mi trovavo?      # copiata al momento dell'invio
  testo: a lezione
Elementi:
- spazio: dove-luogo
  tipo: illustrazione
  codice: luogo-03
  ordine: 1
```

- **La domanda è copiata nel diario:** i testi possono cambiare, un diario deve sempre dire a quale domanda rispondeva.
- **Il server non si fida del browser:** ogni codice si confronta con gli slot attivi, ogni spazio con il racconto, massimo 3 elementi per spazio, lunghezze massime; la domanda si legge dal Panel, non dal modulo.
- **Anti-spam senza cookie:** niente `csrf()` di Kirby (crea un cookie di sessione). Campo trappola nascosto (`sito`, deve restare vuoto), controllo del tempo (un «gettone» con l'ora di apertura firmata dal server: meno di 3 secondi o più di un giorno → scartato) e limiti di lunghezza. Chi viene scartato vede comunque «Grazie», così un robot non impara niente. Lo spam che passa resta tra le bozze, mai pubblicato.
- **Il segreto della firma** è `site/config/.diari-segreto`: si crea da solo al primo invio, è fuori da Git e **non va caricato né cancellato** sul server (se sparisce se ne crea un altro: i moduli aperti in quel momento vanno solo rimandati).
- Il diario non contiene IP. I log del server web (gestiti da SUPSI) registrano comunque gli IP delle visite: l'informativa deve dirlo.

### Filtri dell'archivio: proposte automatiche

All'arrivo il sistema precompila i campi a spunta `corpo`, `luogo` e `strumento`:

1. **dalle illustrazioni inserite** (sempre valide: il codice dello slot è la voce);
2. **da parole cercate solo nelle risposte**, mai nel testo fisso del racconto. Quali risposte lo decide il campo «proponi filtri» di ogni spazio: nel Musicista solo le risposte su luogo e parte del corpo, negli altri profili tutte le risposte. Lo strumento si cerca solo nella risposta alla domanda sullo strumento, in tutti i profili.

Regole delle parole (elenco in un file del codice, `site/config/diari-parole.php`):

- parole intere con le loro forme (spalla/spalle, braccio/braccia);
- sinonimi verso le voci degli slot e dell'elenco strumenti (dita → mano, gomito → braccio, piano → pianoforte);
- modi di dire esclusi («alle spalle», «dare una mano», «a mano a mano»…).

Accanto alle spunte il Panel mostra, per ogni proposta, la frase da cui viene. Le voci del corpo e dei luoghi sono gli slot con un nome (non «Da definire»), anche se spenti; una parola del vocabolario va allo slot che ha quella parola nel nome («braccio» → «Braccio / gomito»). I valori salvati sono i codici degli slot (`corpo-04`), che non cambiano mai. Il team toglie o aggiunge spunte quando legge il diario: **i filtri usano solo il valore finale**.

### Export

- `/diaries/esporta.csv`: generato al momento del download, **mai salvato**, solo per chi è collegato al Panel come Admin o Redazione (gli altri vengono mandati al login). Link nel Panel, nella pagina Diaries, scheda Diari. Separatore `;` e BOM, così Excel lo apre con gli accenti giusti; un testo che inizia con `=`, `+`, `-` o `@` viene preceduto da `'` perché Excel non lo legga come formula.
- Una riga per dato: `diario · stato · inviato · profilo · versione · spazio · domanda · tipo · codice · nome · ordine · testo`. `tipo` è `testo` o `illustrazione` (dal passo 7 anche `corpo`, `luogo`, `strumento`: le spunte finali); il P.S. è uno spazio come gli altri.
- Contiene i testi così come sono salvati, cioè già filtrati (se il filtro di nomi e luoghi è attivo) e con le correzioni del team.
- Niente link con chiave segreta per Excel: inoltrato per errore darebbe accesso a tutti i diari.

## Pubblicazione (S3)

1. **Arriva come bozza** in Diaries › Diari ricevuti, con le proposte dei filtri (e, quando ci sarà, il filtro di nomi e luoghi già applicato).
2. **Il team lo legge:** corregge i testi, controlla le spunte, se vuole scrive la frase per la card.
3. **Pubblica:** stato da Bozza a Pubblicato. Per toglierlo, di nuovo in bozza.
4. **Compare da solo:** pagina del diario (A02), archivio (A01) e, se è tra gli ultimi 3, home (H02).

La Redazione può pubblicare e rimettere in bozza i diari, correggerne i campi, eliminarli (spam, prove; dal 23 dicembre, chiesto dal team) e caricare le immagini degli slot (eccezioni al ruolo, `docs/kirby.md`). Eliminare è definitivo: per togliere un diario solo dal sito basta rimetterlo in bozza.

### Card (H02, A01)

- Illustrazioni: le prime due inserite nel diario; senza illustrazioni, quella del profilo.
- Quando l'archivio è filtrato per profilo, le card prendono il colore del profilo (bordo e fondo delle illustrazioni); al passaggio del mouse il bordo è sempre del colore del profilo.
- Testo: la frase per la card o l'inizio del racconto (dalla frase «La card parte da qui»), tagliato a circa 160 caratteri senza spezzare le parole. Gli spazi senza risposta diventano «…».
- Tutta la card si clicca; il link vero è «leggi», con un nome completo per i lettori di schermo («leggi il diario: Musicista, dicembre 2026»).
- Sotto: profilo · strumento; etichetta «ha trovato una soluzione» se lo spazio «Soluzione» ha una risposta; «leggi →».

### Libretto animato (home e archivio)

Segnaposto dell'animazione di Laura, sempre presente (anche senza diari): `site/snippets/diari/libretto.php`, SVG nella pagina, tratto a matita e acquerello con filtri SVG. Quando entra nello schermo la copertina si apre, le pagine si scrivono, la riga a matita si disegna ed escono le quattro note di Laura (`assets/images/nota-*.webp`, ritagliate da `note-fasi.webp`), che poi ondeggiano. Senza JavaScript o con «riduci movimento»: libro aperto e note ferme. Nella home sta a sinistra (al posto del vecchio campo «Illustrazione»), nell'archivio a destra della testata (su telefono sotto il bottone, più piccolo).

### Archivio (A01)

- Diari pubblicati, i più recenti prima (per data di pubblicazione), **8 alla volta** con «Mostra altri diari» (un link, funziona anche senza JavaScript).
- **Profilo:** filtro sempre visibile. **Cerca nelle storie:** cerca tutte le parole scritte (in qualunque ordine, maiuscole o minuscole) nelle risposte e nella frase per la card.
- **Parte del corpo, Luogo, Strumento:** tendine a spunta con il numero di diari per voce, le voci più frequenti prima. Ogni filtro compare solo quando **almeno 2 voci hanno almeno 3 diari** (o se è già in uso); le voci senza diari non compaiono. «Azzera filtri». Dentro un filtro le voci si sommano (collo *o* schiena), tra filtri diversi valgono tutti (collo *e* palco); i numeri tengono conto degli altri filtri attivi.
- Con JavaScript i filtri si applicano appena si spunta una voce; senza, con il bottone «Applica». La soglia (3) e i diari per pagina (8) sono in `src/archivio.php`.
- Filtri e ricerca stanno nell'indirizzo (`?profilo=…&corpo[]=…&q=…`; «Mostra altri» aggiunge `pagina=2`): si condividono e funzionano senza JavaScript. Archivio vuoto: stessa riga di H01.

### Diario pubblicato (A02)

Sola lettura come D10, larga fino a 75rem su desktop; navbar e piè di pagina nel colore del profilo del diario. Nella lettura (D10, A02) le illustrazioni sono alte quanto la riga del foglio (niente righe vuote). Su desktop il foglio scala con lo schermo: testo da 24px (1024px) a 30px (1440px, come Figma), riga doppia del testo, arrotondata a multipli di 6px. In alto «Torna all'archivio», profilo, strumento e **mese di pubblicazione** (mai la data esatta). In fondo diario precedente e successivo nell'ordine dell'archivio, dentro il filtro attivo se si arriva da un archivio filtrato (il primo non ha «precedente», l'ultimo non ha «successivo»), «Torna all'archivio» e il riquadro «Vuoi raccontare anche tu la tua storia?».

## Filtro automatico di nomi e luoghi (ultima priorità)

- **All'invio, prima di salvare** (l'originale non resta sul server): le parole **con la maiuscola** presenti in elenchi pubblici (nomi propri più diffusi, comuni svizzeri e italiani di confine, scuole e conservatori) diventano `[nome]` o `[luogo]`. Email, numeri di telefono e link si tolgono sempre.
- Nel Panel si evidenziano le parole con la maiuscola a metà frase che il filtro non conosce.
- **Limiti** (da discutere prima di svilupparlo): non riconosce nomi scritti in minuscolo, soprannomi, iniziali o nomi rari; può coprire parole che sono anche nomi (Rosa, Sole, Serena, Monte…) o la prima parola di una frase; gli elenchi vanno scaricati una volta e inclusi nel codice (dimensione, licenza, aggiornamento). Per questo la lettura del team resta obbligatoria. Se non c'è tempo si fa dopo la consegna.

## File

```
site/blueprints/pages/diaries.yml · racconta.yml · racconto.yml · diario.yml · servizio.yml · sezione-diaries.yml
site/blueprints/blocks/frase.yml · spazio.yml
site/blueprints/files/illustrazione-diario.yml
site/templates/diaries.php            archivio (A01)
site/templates/racconta.php           compilazione (D01–D10)
site/templates/diario.php             diario pubblicato (A02)
site/templates/servizio.php           privacy e accessibilità
site/controllers/diaries.php          archivio: filtri, conteggi, pagine
site/controllers/diario.php           A02: precedente e successivo dentro i filtri
site/controllers/racconta.php         profilo attivo; senza JavaScript riceve l'invio: conferma o errore
site/controllers/racconta.json.php    invio con JavaScript (+ templates/racconta.json.php)
site/snippets/diari/racconto.php      il racconto: frasi e spazi (compilazione, conferma, A02)
site/snippets/diari/benvenuto.php     D01
site/snippets/diari/conferma.php      D10
site/snippets/diari/illustrazioni.php colonna / pannello dal basso
site/snippets/diari/card.php          card di home e archivio
site/snippets/sezioni/sezione-diaries.php  sezione della home (H01, H02)
site/plugins/diari/index.php          hook di pubblicazione, metodi delle pagine, rotta dell'export
site/plugins/diari/src/salva.php      controlli, anti-spam e salvataggio del diario
site/plugins/diari/src/esporta.php    export CSV
site/plugins/diari/src/filtri.php     voci dei filtri e proposte all'arrivo
site/plugins/diari/src/archivio.php   archivio, card e A02: filtri, ricerca, anteprima, mese
site/config/diari-parole.php          vocabolario: forme, sinonimi, modi di dire, strumenti
assets/js/diari.js                    compilazione: spazi, profili, invio, istruzioni
assets/js/diari-illustrazioni.js      trascinamento, «tocca e inserisci», pannello mobile
assets/js/diari-istruzioni.js         D02: posizione e comparsa dei fumetti
assets/js/diari-archivio.js           A01: filtri applicati subito, tendine
site/snippets/diari/pannello.php      M02, pannello dal basso
site/snippets/diari/istruzioni.php    D02
assets/css/diari.css                  caricato solo nelle pagine dei Diaries
```

## Percorso

Un passo = un ramo e una pull request, verificato prima del successivo. Consegna: **martedì 22 dicembre**.

**Sabato 19**
- [x] **0. Documentazione** (`claude/diaries-v8-documentazione`). Questo documento, `docs/ontology.md`, `docs/architecture.md`, `AGENTS.md`, `.gitignore`. *Verifica:* rilettura.
- [x] **1. Modello dati e contenuti** (`claude/diaries-modello`). Blueprint, i 4 racconti dal PDF, i 27 slot con segnaposto e i 10 disegni attivi, pagine di servizio con segnaposto, permessi della Redazione. *Verifica:* Panel in locale come amministratrice e come Redazione.
- [x] **2. Compilazione, solo testo** (`claude/diaries-compilazione`). Layout desktop e mobile, benvenuto, cambio profilo con le risposte tenute, spazi S1, `beforeunload`, versione senza JavaScript. *Verifica:* confronto con D01, D03, D04, D05, D08, M01, M05; solo tastiera.
- [x] **3. Invio, bozza ed export** (`claude/diaries-invio`). Controller, controlli, anti-spam, bozza, messaggio d'errore, D09, D10, export CSV. *Verifica:* un diario per profilo arriva nel Panel; `git status` pulito; cartella resa non scrivibile → messaggio; CSV in Excel.

**Domenica 20**
- [x] **4. Illustrazioni** (`claude/diaries-illustrazioni`). Slot dal Panel, trascinamento, «tocca e inserisci», massimo 3, rimozione, controlli sul server. *Verifica:* D05–D07; solo tastiera; slot spenti, gruppo vuoto, nessuna illustrazione.
- [x] **5. Mobile** (`claude/diaries-mobile`). Pannello dal basso con schede, barra scura, tastiera. *Verifica:* M01–M05 su un telefono vero.
- [x] **6. Istruzioni e rifiniture** (`claude/diaries-istruzioni`). D02, «Rivedi le istruzioni», `prefers-reduced-motion`, icone SVG. *Verifica:* D02 con e senza illustrazioni.

**Lunedì 21**
- [x] **7. Pubblicazione e proposte dei filtri** (`claude/diaries-pubblicazione`). Stati, mese, frase per la card, campi a spunta, proposte da illustrazioni e parole con la frase d'origine, diario leggibile nel Panel. *Verifica:* diari di prova con «spalle», «dita», «piano», «alle spalle», «dare una mano».
- [x] **8. Archivio e diario pubblicato** (`claude/diaries-archivio`). A01 con filtri, conteggi, ricerca e «Mostra altri»; A02 con precedente e successivo. *Verifica:* A01, A02; filtri con 0, 2 e 3 diari per voce.
- [x] **9. Home, menu e pagine di servizio** (`claude/diaries-home`). H01/H02, voce «Diaries», PR01, AC01, link nel piè di pagina. *Verifica:* H01, H02, PR01, AC01; Diaries in bozza → nessuna traccia sul sito.
- [ ] **10. Controllo finale e messa online.** `npm run check`, axe, Lighthouse, VoiceOver, zoom 200 %; test locale dei 4 profili; checklist di deploy (sotto).

**Martedì 22**
- [ ] **11. Correzioni.**
- [ ] **12. Filtro di nomi e luoghi** (`claude/diaries-filtro-nomi`), se c'è tempo; altrimenti dopo la consegna.

**Se il tempo non basta**, si rimanda in quest'ordine: filtro di nomi e luoghi → proposte dalle parole (restano quelle dalle illustrazioni e le spunte a mano) → ricerca nell'archivio.

### Checklist di messa online (SFTP su `web1.supsi.ch`)

1. Scaricare dal server `content/` e `site/accounts/` (file nascosti visibili) come copia.
2. Caricare `site/` (senza `site/accounts/` e senza `site/config/.diari-segreto`), `assets/` e **solo le cartelle nuove** di `content/`: `_drafts/diaries/` (in bozza, **senza** le cartelle `d-…` e `_drafts/` dei diari di prova locali), `home/_drafts/diaries/`, `_drafts/privacy/`, `_drafts/accessibilita/`. Il resto di `content/` del server non si sovrascrive (in particolare `content/home/` e `content/site.txt`: solo la sottocartella nuova). `kirby/` non cambia.
3. Permessi `777` ricorsivi sulle cartelle nuove (e su `site/config/`, dove al primo invio nasce `.diari-segreto`); controllare `https://happy.supsi.ch/api/system`.
3b. Nel Panel: Home › Sezioni › «Diaries» → Pubblicata, e spostarla nell'ordine voluto (prima di Contatti). Finché la pagina Diaries è in bozza non si vede comunque.
4. Pubblicare la pagina Diaries solo per il test (o provarla collegati al Panel), fare **un invio di prova** in produzione.
5. Verificare che arrivi **come bozza** nel Panel e che non sia raggiungibile dal sito.
6. **Pubblicarlo** e verificare card in home, archivio (filtri e ricerca) e pagina del diario.
7. **Scaricare l'export** e aprirlo.
8. **Cancellare il diario di prova** e verificare che spariscano card, archivio e pagina.
9. Rimettere Diaries in bozza finché l'informativa non ha il testo di Cinzia.
10. Quando si pubblicano privacy e accessibilità, il link nel piè di pagina compare da solo (nome breve: «Nome nel piè di pagina» della pagina).

La cartella da caricare si prepara da git, mai dalla copia locale (che ha diari e prove): `git archive HEAD site assets content/_drafts/diaries content/_drafts/privacy content/_drafts/accessibilita content/home/_drafts/diaries | tar -x -C <cartella>`.

Prove già fatte in locale (19 dicembre): invio con e senza JavaScript, bozza, proposte dei filtri, pubblicazione, archivio con filtri, ricerca e «Mostra altri», diario pubblicato con precedente/successivo, home H01 e H02, Diaries in bozza senza tracce, export CSV. Da fare: telefono vero, VoiceOver, CSV aperto in Excel.

## Decisioni aperte

| Decisione | Da chi | Blocca |
|---|---|---|
| Testo dell'informativa sulla privacy (compresa la frase sui log del server con gli IP) | Cinzia | Pubblicazione della pagina Diaries |
| Testo della dichiarazione di accessibilità | Nerea, dopo le verifiche | Pubblicazione |
| Animazione del diario nella home | Laura | Nessun passo: per ora il libretto animato segnaposto (`snippet diari/libretto`) |
| Immagini definitive degli slot | Team | Nessun passo: si sostituiscono dal Panel |
| Backup dei diari: chiedere a SUPSI se il server ha già un backup di `content/` | Ginevra | Messa online |
