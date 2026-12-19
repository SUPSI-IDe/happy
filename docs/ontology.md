# Ontologia dei contenuti

I tipi di contenuto del sito. Ogni tipo ha campi fissi, è un *blueprint* di Kirby in `site/blueprints/` e i suoi contenuti stanno in `content/`.

## Struttura del sito

Il sito è un **one-pager**: la home contiene tutte le sezioni, una sotto l'altra. A parte ci sono solo le tre pagine dei profili, i Diaries e le pagine di servizio.

```
Home (hero: logo, mascotte, video, "Cos'è Happy?")
├── Perché Happy?        sezione
├── Vuoi partecipare?    sezione      → con il bottone "Partecipa al progetto"
├── A chi ci rivolgiamo  destinatari  → card verso le pagine dei profili
├── Le fasi del progetto fasi         → fase, fase, …
├── Diaries              sezione-diaries → ultime 3 card dei diari pubblicati (voce di menu verso l'archivio)
├── La Ricerca           ricerca      → tema, tema, …
├── Il team              team         → gruppo, gruppo, …
└── Contatti             contatti
Insegnanti · Famiglie · Professionisti   profilo (pubblicate e ordinate: sono le card)
Diaries                  diaries      archivio dei diari pubblicati; in bozza = niente Diaries sul sito
├── Racconta             racconta     → racconto ×4 (uno per profilo): la compilazione
└── d-xxxxxx …           diario       bozze (ricevuti) e pubblicati, mai su Git
Privacy · Accessibilità  servizio     (fuori dalla home e dalla navbar, link nel piè di pagina)
```

Ogni sezione è una pagina figlia della home: l'ordine nel pannello è l'ordine sulla pagina, solo le sezioni pubblicate si vedono, e il nome della cartella diventa l'ancora (`#ricerca`). Le sezioni non hanno un indirizzo proprio: chi apre `/home/ricerca` viene mandato a `/#ricerca`.

## Tipi

| Tipo | Campi principali | Note |
|---|---|---|
| **Home** | titolo, voce di menu, illustrazione, video (MP4), sottotitoli (.vtt), immagine del video, crediti del video, titolo e testo della presentazione | Il titolo è il nome accessibile del logo SVG, l'unico `h1`. La presentazione è "Cos'è Happy?": sta nella hero perché su desktop condivide la schermata con il video. Il video compare solo insieme ai suoi sottotitoli; l'immagine del video è la sua copertina e, senza video, prende il suo posto. Il nome esteso del progetto viene dal sito |
| **Sezione** | titolo, voce di menu, parte della sezione precedente, testo, illustrazione, bottone "Partecipa" | Sezione di testo: Perché Happy?, Come partecipare (con il bottone). "Parte della sezione precedente" la rende una sottosezione: titolo `h3` con l'aspetto titolo-2, senza segno (anche in A chi ci rivolgiamo). Un sottotitolo nel testo (### nel pannello) diventa un `h3`: in una sottosezione meglio non usarlo |
| **Destinatari** | titolo, voce di menu, parte della sezione precedente, testo, testo del link delle card, illustrazione | A chi ci rivolgiamo. Le card si creano da sole dalle pagine dei profili pubblicate, nel loro ordine (Sito → Pagine); la card mostra il titolo del profilo. L'illustrazione si vede solo su mobile, sotto le card |
| **Fasi** | titolo, voce di menu | Contiene le fasi, nell'ordine del pannello |
| **Fase** | titolo, illustrazione (16:9), descrizione | Il numero della fase è la sua posizione, non un campo. Si vedono solo le fasi pubblicate, nell'ordine del pannello |
| **Ricerca** | titolo, voce di menu, testo, titolo dei riferimenti | Contiene i temi, nell'ordine del pannello |
| **Tema** | titolo, strumento (illustrazione decorativa), anteprima, continuazione, riferimenti (autori e anno, titolo, link DOI, rivista) | Una tendina della Ricerca: strumento, titolo e anteprima sempre visibili; aprendola, la continuazione del testo e i riferimenti, con il link DOI sul titolo dell'articolo |
| **Team** | titolo, voce di menu | Contiene i gruppi. Il primo è sempre aperto, gli altri sono tendine |
| **Gruppo** | titolo, membri (nome, link, ruolo, ente dal più piccolo al più grande, senza link) | Gruppo di progetto, Consulenti, Partner, Scuole. Per i partner e le scuole basta il nome: se nessun membro ha ruolo o ente, il gruppo è un elenco di nomi |
| **Contatti** | titolo, voce di menu, testo, email, illustrazione | Chiude la home prima del piè di pagina: titolo piccolo senza segno, mascotte decorativa. È una sezione a sé (con la sua voce di menu e il suo `h2`) perché i contatti non riguardano solo il team |
| **Profilo** | titolo, colore, illustrazione (il personaggio), introduzione, titolo e testo di "Come partecipare", testo e link del bottone del sondaggio, testo dopo il bottone | Insegnanti di musica (rosa), Famiglie (arancione), Professionisti della salute (blu). Il colore colora la pagina e la navbar, sceglie la macchia della card e le note intorno al personaggio. L'etichetta sopra il titolo è il titolo della sezione A chi ci rivolgiamo |
| **Sezione Diaries** | titolo, voce di menu, testo, bottone «Racconta la tua storia» e nota, riga senza diari, «Leggi tutti i diari», illustrazione | Sezione della home: ultime 3 card pubblicate o, senza diari, una riga. La voce di menu porta all'archivio. Compare solo se la pagina Diaries è pubblicata |
| **Diaries** | testi dell'archivio, illustrazioni (3 gruppi da 9 slot fissi: codice, immagine, nome, attivo) | L'archivio dei diari pubblicati (`/diaries`). È anche l'interruttore di tutta la funzione: in bozza, niente Diaries sul sito. Dettagli in `docs/diaries.md` |
| **Racconta** | testi dell'interfaccia (benvenuto, istruzioni, colonna delle illustrazioni, barra d'invio, popup, conferma, errore), pagina dell'informativa (selezione di una pagina) | La compilazione (`/diaries/racconta`). Contiene i 4 racconti |
| **Racconto** | nome del profilo, colore, illustrazione del profilo, racconto (blocchi Frase e Spazio) | Uno per profilo: Musicista, Insegnante musicista, Genitore, Professionista della salute |
| **Diario** | profilo, inviato (giorno), pubblicato (mese), versione, risposte, elementi, frase per la card, parte del corpo, luogo, strumento | Creato all'invio come bozza, con titolo casuale. Pubblicato = stato «Pubblicato» di Kirby: ha la sua pagina ed entra in archivio e in home |
| **Pagina di servizio** | titolo, data di aggiornamento, sezioni (titolo e testo) | Fuori dalla home e dalla navbar, link nel piè di pagina: Informativa sulla privacy, Dichiarazione di accessibilità |

### Blocchi e file dei Diaries

| Tipo | Campi | Note |
|---|---|---|
| **Frase** (blocco) | testo, «la card parte da qui» | La parte fissa del racconto |
| **Spazio** (blocco) | codice, domanda, proponi filtri (parte del corpo / luogo / strumento), «Soluzione» | Lo spazio da completare. Il codice non si cambia dopo l'inizio della raccolta |
| **Illustrazione dei Diaries** (file) | — | L'immagine di uno slot; nome e codice stanno nello slot |

Il **sito** contiene i dati comuni a tutte le pagine: il nome esteso del progetto, il bottone "Partecipa al progetto" (testo e link al modulo), la condivisione (descrizione e immagine dell'anteprima del link) e il piè di pagina.

## Regole

- I contenuti testuali sono definitivi: si inseriscono così come sono, senza riscriverli.
- Ogni nuovo tipo di contenuto va prima aggiunto qui, poi nel codice.
- Un dato sta in un solo posto. Se serve in più punti (il nome esteso, il bottone "Partecipa"), sta nel sito e i componenti lo leggono da lì.
- Le illustrazioni decorative (note, doodle) non sono contenuti: non hanno campi, le disegna lo snippet della sezione.
- I Diaries sono una pagina a sé (vedi `docs/diaries.md`). Risorse e Toolkit torneranno dopo il rilascio come nuove sezioni della home.
