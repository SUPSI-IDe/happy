# Architettura

## Stack

- **Kirby 5:** CMS in PHP, senza database. I contenuti sono file di testo in `content/`; i tipi di contenuto sono blueprint YAML in `site/blueprints/`; le pagine si costruiscono con template e snippet PHP. Dettagli, pannello e ruoli in `docs/kirby.md`.
- **CSS vanilla con custom properties:** nessun framework; tutti i valori grafici vengono dai design token.
- **JavaScript:** solo dove serve (il menu su mobile, il tasto play del video, il carosello delle fasi, le tendine della Ricerca e del Team), sempre come miglioramento: senza, il sito funziona. Unica eccezione, i Diaries: senza JavaScript gli spazi restano campi di testo e il diario si invia, ma le illustrazioni richiedono JavaScript.
- **Video:** sul server del sito, non su una piattaforma esterna (niente cookie né script di terzi): MP4 (H.264) compresso, con i sottotitoli in un file `.vtt`. Kirby non conosce i `.vtt`: li registra il plugin `site/plugins/sottotitoli`. Un video troppo pesante per il caricamento dal pannello si carica con FileZilla nella cartella della pagina e poi si sceglie nel pannello. I video non vanno in git (`.gitignore`).
- **Form:** link a moduli esterni (Qualtrics della SUPSI); il link del bottone "Partecipa" sta in Sito → Generale. Unica eccezione, i Diaries: un form interno al sito. I diari inviati diventano bozze figlie della pagina Diaries (esclusi da Git, anche dopo la pubblicazione) e il CSV si genera al momento, solo per chi è collegato al pannello (vedi "Diaries" sotto).
- **Hosting:** SUPSI, `happy.supsi.ch` (da confermare: PHP 8.2 o più recente).

## Struttura delle cartelle

```
MAInD-HAPPY/
├── AGENTS.md              ← indice e regole d'oro
├── CLAUDE.md              ← rimanda ad AGENTS.md
├── docs/                  ← documentazione per argomento
├── index.php · composer.json  ← avvio di Kirby (la cartella kirby/ la scarica Composer)
├── assets/
│   ├── css/
│   │   ├── tokens.css     ← colori, font, spaziature (dalle variabili Figma)
│   │   ├── fonts.css      ← @font-face di Fraunces e Urbanist
│   │   ├── base.css       ← reset, tipografia, focus
│   │   ├── layout.css     ← griglia a colonne
│   │   └── components.css ← bottone, navbar, footer
│   ├── fonts/             ← Fraunces e Urbanist (woff2) e licenze
│   ├── images/            ← SVG del sito: logo "Happy" (per l'h1 della home), segno dei titoli,
│   │                        bordo a pennello, note e stelline intorno ai personaggi dei profili
│   └── js/                ← menu su mobile
├── site/
│   ├── blueprints/        ← pages/ un file per tipo di contenuto (vedi ontology.md),
│   │                        fields/ campi riusati in più tipi, users/ i ruoli
│   ├── templates/         ← una pagina intera: home, profilo, e default.php per le altre
│   ├── snippets/          ← layout, navbar, hero, footer, bottone, sezione (struttura comune), membri, immagine;
│   │                        sezioni/ uno per tipo di sezione
│   ├── plugins/           ← sottotitoli: Kirby accetta i file .vtt; versioni: CSS e JS con la data
│   │                        di modifica nell'indirizzo, così dopo un aggiornamento il browser non usa i vecchi;
│   │                        nuova-scheda: i link esterni (e le card dei profili) si aprono in una nuova scheda;
│   │                        redazione: interruttore «Mostra» e campi bloccati per il ruolo Redazione (docs/kirby.md)
│   └── config/            ← impostazioni e redirect delle sezioni
├── content/               ← home/ con una cartella per sezione (1_perche, 2_a-chi…),
│                            insegnanti · famiglie · professionisti
└── scripts/               ← controlli automatici (npm run check)
```

## Layout a colonne

- Griglia CSS Grid: **4 colonne su mobile, 12 su desktop**.
- Ogni sezione è una fascia a tutta larghezza (`.sezione`) con un container interno (`.contenitore`) e, dove serve, una `.griglia`. Margini e gutter sono in `tokens.css`, vedi `docs/design-tokens.md`.
- Le sezioni a colonne della home si impilano in verticale sotto il breakpoint.
- Testo corrente con larghezza massima di 42.5rem (`--colonna-testo`, le colonne 7–12 del desktop).

## Il one-pager

La home è l'unica pagina lunga: il template `home` disegna la hero (l'unico `h1`) e poi, una sotto l'altra, le sezioni pubblicate, cioè le pagine figlie della home (vedi `docs/ontology.md`). Ogni sezione si disegna con lo snippet del suo tipo, `sezioni/<tipo>.php`; finché non esiste vale `sezioni/sezione.php`.

Gli snippet dei tipi non ripetono la struttura: usano lo snippet `sezione`, che crea il `<section>` (con `id` uguale al nome della cartella, l'ancora del menu), il titolo `h2` con il segno a pennello nelle colonne 1–5 e il contenuto nelle colonne 7–12. Il tipo fornisce solo il contenuto (slot predefinito) e, se serve, qualcosa sotto il titolo (slot `laterale`) o sotto tutta la sezione, a tutta larghezza (slot `sotto`, per esempio le card dei profili).

Le sezioni non hanno un indirizzo proprio: una regola in `site/config/config.php` manda `/home/ricerca` a `/#ricerca`, così anche l'anteprima del pannello porta al punto giusto.

## Diaries

Il modulo dei diari è una pagina a sé, fuori dal one-pager, in sviluppo: struttura, file e percorso in `docs/diaries.md`. I principi già fissati:

- `/diaries` è l'archivio dei diari pubblicati, `/diaries/racconta` la compilazione (un racconto per profilo, tutti nella stessa pagina), `/diaries/d-xxxxxx` un diario pubblicato.
- La pagina Diaries fa da interruttore: in bozza, niente sezione in home, niente voce di menu, niente pagine.
- `diari.css` si carica solo nelle pagine dei Diaries.
- Le illustrazioni sono slot fissi accesi e spenti dal pannello: senza slot attivi la loro sezione sparisce senza rompere il resto.
- I diari inviati sono bozze in `diaries/_drafts/`, mai su Git (nemmeno pubblicati: `diaries/d-*`). Finché la pagina Diaries è in bozza tutto sta sotto `content/_drafts/diaries/`. Il CSV non si salva: lo genera il server al momento.

## Struttura di ogni pagina

Nel `<head>` lo snippet `layout` mette il titolo della scheda (prima la pagina, poi "HAPPY"; sulla home il nome esteso), la descrizione e l'anteprima del link (Open Graph, da Sito → Condivisione; i profili usano la loro introduzione) e la favicon (il musicista col violino su verde: `favicon.ico` nella radice, anche per i browser che la cercano lì, e in `assets/images/` i PNG `favicon-16x16`, `favicon-32x32`, `apple-touch-icon` (180 px, iPhone) e `icon-192` (Android)).

Lo snippet `layout` mette in ogni pagina: il link "Vai al contenuto" (per la tastiera), la `Navbar` e `<main id="contenuto">` con il contenuto della pagina (un solo `h1`). Poi il `Footer`. I template lo usano con `snippet('layout', slots: true)` e scrivono solo il contenuto. Con `'main' => '…'` il `<main>` riceve delle classi: le pagine dei profili lo colorano così (`su-colore fondo-<colore>`), e la `Navbar` prende lo stesso colore dal campo `colore` della pagina (verde salvia se non c'è).

## Componenti

| Componente (snippet) | Uso |
|---|---|
| `Navbar` | Logo, voci (la presentazione e le sezioni della home con una voce di menu, come link alle ancore) e la linea sotto (unico divisore della pagina). Su mobile le voci stanno dietro un pulsante menu (due linee che diventano una X), che apre un menu a tutto schermo con il bottone "Partecipa"; si chiude scegliendo una voce o con Esc, e intanto il resto della pagina non si raggiunge. Senza JavaScript le voci restano visibili |
| `Footer` | Piè di pagina uguale in tutte le pagine, su fondo verde salvia con testo bianco: nome del progetto, contributo (testo e logo del finanziatore), titolari, partner ("In collaborazione con"), link e copyright. Tutto modificabile dal pannello (Sito → Piè di pagina). I loghi passano dallo snippet `loghi` |
| `Hero` | Logo SVG (l'`h1`), nome esteso, mascotte, video e presentazione "Cos'è Happy?" con il bottone "Partecipa" |
| `Section` (`sezione`) | Struttura comune delle sezioni della home: titolo con segno a pennello nelle colonne 1–5 (fermo mentre si scorre), contenuto nelle 7–12, allineati sulla linea di base; su mobile in colonna |
| `Card` (in `sezioni/destinatari`) | Card dei profili: un link alla pagina del profilo, sulla macchia a matita del suo colore; tre varianti di posizione e rotazione (vedi `docs/design-tokens.md`, "Card dei profili") |
| `Button` (`bottone`) | Bottone o link con l'aspetto di un bottone. Varianti `pieno` e `contorno`; con `href` è un link |
| Video (nella `Hero`) | `<video>` del browser, 16:9, con i controlli e i sottotitoli attivi. Non parte da solo e si scarica solo quando si preme play (`preload="none"`); fino ad allora mostra la copertina, con un grande tasto play al centro (`assets/js/video.js`, che poi porta il focus sul video; senza JavaScript restano i controlli del browser). Sotto, i crediti del video dal pannello, chiusi in una riga che si apre (`<details>`, funziona anche senza JavaScript). Senza sottotitoli non compare |
| Tendine (`sezioni/ricerca`, `sezioni/team` e `assets/js/tendine.js`) | Il titolo è un bottone dentro l'`h3` che apre e chiude ciò che controlla (`aria-expanded`, `aria-controls`): nella Ricerca la continuazione del testo e i riferimenti, nel Team l'elenco del gruppo. Senza JavaScript restano aperte. Lo script è un modulo, così il browser lo esegue una volta sola anche se lo caricano due sezioni |
| Immagine (`immagine`) | Ogni immagine caricata dal pannello: Kirby ne crea versioni WebP più piccole (qualità 80, `site/config/config.php`) e il browser sceglie la misura adatta (`srcset` e `sizes`). Si scarica solo quando ci si avvicina (`loading="lazy"`), tranne nella hero. Nel pannello si carica l'originale |
| Membri (`membri`) | L'elenco di un gruppo del team: persone (nome come link, ruolo ed ente) o soli nomi (partner, scuole), a seconda dei campi compilati |
| Carosello delle fasi (`sezioni/fasi` e `assets/js/fasi.js`) | Una fase alla volta, con frecce e pallini (bottoni con un nome per lo screen reader; la fase nuova viene letta, `aria-live`). Senza JavaScript le fasi restano un elenco |
