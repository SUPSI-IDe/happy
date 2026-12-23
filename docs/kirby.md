# Kirby: sito e pannello

Il sito è costruito direttamente con **Kirby** (CMS in PHP, senza database: i contenuti sono file di testo in `content/`). Va online su `happy.supsi.ch`. Non c'è un passaggio intermedio: i template, gli snippet e i blueprint di questo repository sono quelli del sito vero.

## Lavorare in locale

Serve una volta sola (sul Mac): Homebrew, poi PHP e Composer.

```bash
brew install php composer
composer install        # scarica Kirby (cartelle kirby/ e vendor/, non sono nel repository)
composer dev            # avvia il sito su http://localhost:8000
```

La prima volta apri `http://localhost:8000/panel`: Kirby chiede di creare l'account amministratore. L'account vale solo sul tuo computer (`site/accounts/` non va su Git).

Per fermare il sito: `Ctrl+C` nel Terminale.

## Dove sta cosa

| Cosa | Dove |
|---|---|
| Stile (token, base, layout, componenti, font) | `assets/css/`, `assets/fonts/` |
| Script (menu su mobile) | `assets/js/` |
| Struttura comune delle pagine | `site/snippets/layout.php` |
| Componenti | `site/snippets/` (`navbar`, `hero`, `sezione`, `footer`, `bottone`); le sezioni della home in `site/snippets/sezioni/` |
| Template delle pagine | `site/templates/` (se un template manca vale `default.php`) |
| Campi e pannello di ogni tipo di contenuto | `site/blueprints/pages/` (vedi `docs/ontology.md`); i campi usati in più tipi in `site/blueprints/fields/` |
| Contenuti | `content/` (una cartella per pagina; le sezioni sono in `content/home/`, il prefisso `1_` è l'ordine) |
| Impostazioni | `site/config/config.php` |

## Contenuti e pannello

- **Sezioni della home:** sono le pagine figlie della home. Si riordinano trascinandole.
- **Mostrare e nascondere:** ogni sezione della home, ogni fase, tema della Ricerca e gruppo del team, il video e la presentazione della home e i tre blocchi dei profili (introduzione, illustrazione, seconda parte) hanno l'interruttore **«Mostra»**. Spento, la sezione non compare sul sito (né nel menu), ma il contenuto resta salvato. Un valore vuoto vale acceso: i contenuti scritti prima dell'interruttore restano visibili. Nei template: `->visibili()` per un elenco di pagine, `->mostra()->toBool(true)` per una sola (plugin `redazione`).
- **Menu:** le voci sono le sezioni pubblicate e visibili con una "Voce di menu"; senza, la sezione non va nel menu. L'ordine è quello delle sezioni.
- **Dati comuni:** nome esteso del progetto e bottone "Partecipa al progetto" (testo e link al modulo) in Sito → Generale.
- **Piè di pagina:** etichette, testo del contributo, loghi (titolari, finanziatore, partner) e link si modificano in Sito → Piè di pagina. Ogni logo, aperto, ha il nome dell'ente (testo alternativo, obbligatorio), il link al suo sito e la larghezza su desktop in px: su mobile si riduce da sola. Un link senza indirizzo resta semplice testo.

## Campi vuoti

Ogni campo del pannello può essere vuoto (un'etichetta cancellata, un'immagine senza testo alternativo, un campo nuovo che il `content/` del server non ha ancora). Negli snippet un campo si stampa con il suo metodo `->esc()` (`$site->nome_esteso()->esc()`, `$file->alt()->esc('attr')`), che con un campo vuoto restituisce testo vuoto. Mai `esc($campo->value())`: con un campo vuoto `value()` è `null` e la pagina si blocca con un errore.

## Ruoli

- **Amministratore:** può fare tutto.
- **Redazione** (`site/blueprints/users/redazione.yml`, per Cinzia e il suo team): modifica i contenuti, ma la struttura del sito resta fissa.
  - **Può:** modificare i testi dei campi che esistono già (titoli, paragrafi, etichette, link), il titolo di una pagina e il testo alternativo delle immagini; mostrare o nascondere le sezioni con «Mostra»; pubblicare una pagina preparata come bozza, scegliendo la posizione; correggere le righe degli elenchi (membri del team, riferimenti, link del piè di pagina); gestire i loghi del piè di pagina (caricarli, toglierli, sostituirli, riordinarli: `files/logo.yml`); cambiare il proprio nome e la propria password; vedere l'elenco degli utenti e aggiungerne, solo con il ruolo Redazione.
  - **Non può:** creare, cancellare (tranne i diari dei Diaries), duplicare, spostare o riordinare pagine; cambiarne l'indirizzo o il template; togliere dal sito una pagina pubblicata; aggiungere, cancellare o riordinare le righe degli elenchi; caricare, sostituire, rinominare o cancellare immagini e video (tranne i loghi) o toglierli da un campo; cambiare le impostazioni d'aspetto (colore del profilo, «Parte della sezione precedente», bottone «Partecipa», larghezza dei loghi) e il titolo del sito; entrare in Sistema e Lingue; creare amministratori; modificare o eliminare gli account degli altri; cambiarsi ruolo.
  - **Come:** i comandi su pagine e file li toglie dal pannello il ruolo. Per i campi il plugin `site/plugins/redazione` aggiunge tipi propri, identici a quelli di Kirby per l'amministratore e bloccati per gli altri: `files-admin`, `select-admin`, `toggle-admin`, `number-admin` (sola lettura) e `structure-admin` (righe modificabili, ma senza aggiungerne, toglierne o riordinarle). Un campo nuovo che la redazione non deve cambiare usa uno di questi tipi.
  - **Due comandi restano visibili** perché Kirby non li nasconde per un solo ruolo: il cestino sulle righe degli elenchi e «Bozza»/«Non in elenco» nello stato di una pagina pubblicata. Se la redazione li usa, il salvataggio viene rifiutato con un messaggio (hook del plugin).
  - **Diaries:** la Redazione pubblica i diari e li rimette in bozza (eccezione nel plugin: per i diari «togliere dal sito» si può), ne corregge risposte, frase per la card e filtri, e carica o sostituisce le immagini degli slot (`files/illustrazione-diario.yml`). Nei racconti corregge frasi e domande, ma i codici degli spazi, le opzioni dei filtri e «Soluzione» sono bloccati (`slug-admin`, `checkboxes-admin`, `toggle-admin`). Può anche eliminare un diario, in bozza o pubblicato (`delete` in `pages/diario.yml`): è definitivo, Kirby non ha un cestino.
- Il ruolo Partner (per i video del Toolkit) tornerà con il Toolkit, dopo il rilascio.

Un utente nuovo si crea dal pannello: Utenti → Aggiungi nuovo utente. Alla Redazione Kirby propone solo il ruolo «Redazione»; un amministratore lo crea solo un altro amministratore. Conviene scrivere sempre una password (nel modulo non è obbligatoria): la persona la cambia poi da «Il tuo account». Eliminare un account o cambiarne l'email resta a chi amministra il sito.

## Cosa non va su Git

`kirby/` e `vendor/` (li scarica Composer), `media/` (miniature generate), `site/accounts/` (utenti e password), `site/cache/`, `site/logs/`, `site/sessions/`, `site/config/.license` (licenza). Sono tutti in `.gitignore`.

## Messa online

Il sito si carica con FileZilla in SFTP su `web1.supsi.ch`, con l'account SUPSI. La cartella del sito sul server è `/supsi_happy/docs`.

**Cosa caricare:** `assets/`, `content/` (solo la prima volta, o per una pagina nuova: vedi sotto), `kirby/`, `site/` e `index.php` (il `.htaccess` è già sul server, creato con Luca). `vendor/` non serve: `index.php` carica Kirby direttamente da `kirby/`. Nient'altro: `docs/`, `scripts/`, `node_modules/`, i file di configurazione (`composer.json`, `package.json`, `AGENTS.md`…) e simili non servono al sito e potrebbero essere leggibili da chiunque. Il `content/` del server non si sovrascrive mai, perché contiene le modifiche fatte dal pannello online.

**Permessi:** sul server PHP gira con un utente diverso da quello SFTP, quindi le cartelle in cui Kirby scrive vanno messe a `777`. In FileZilla: tasto destro → *File permissions…* → `777`, *Recurse into subdirectories*, *Apply to all files and directories*. Le cartelle sono `content/`, `media/`, `site/accounts/`, `site/sessions/` e `site/cache/` (se mancano, si creano vuote).

Attenzione: le cartelle create da PHP risultano di proprietà di `nobody` (permessi `dr-xrwsr-x`) e l'utente SFTP **non può cambiarne i permessi**: FileZilla accetta il `777` ma non succede nulla. In quel caso la cartella va **rinominata (`nome_old`) e ricreata** da FileZilla (così diventa dell'utente SFTP) e poi messa a `777`. Vedi «Se qualcosa si rompe online».

**Account amministratore:** online il pannello non si installa (Kirby blocca l'installazione sui server pubblici). Si carica invece la cartella dell'account creata in locale, da `site/accounts/` a `/supsi_happy/docs/site/accounts/`, e poi si rimette `777` su `site/accounts/`. La password è quella del pannello in locale.

**Password dimenticata:** la password è salvata solo come hash in `site/accounts/<id>/.htpasswd`. Per verificarla in locale, senza limiti di tentativi (online, dopo 30 tentativi Kirby blocca l'accesso per 10 minuti: vedi «Nessuno riesce a entrare»):

```bash
php -r '$p = readline("Password: "); echo password_verify($p, trim(file_get_contents("site/accounts/<id>/.htpasswd"))) ? "OK\n" : "NO\n";'
```

Per impostarne una nuova, si genera un nuovo `.htpasswd` e lo si carica nella stessa cartella sul server (sovrascrivendo). FileZilla nasconde i file che iniziano col punto: *Server → Force showing hidden files*.

```bash
php -r '$p = readline("Nuova password: "); file_put_contents("site/accounts/<id>/.htpasswd", password_hash($p, PASSWORD_DEFAULT));'
```

Ancora da chiarire con SUPSI: la licenza Kirby per `happy.supsi.ch`, i proprietari delle cartelle scritte da PHP (oggi `777`, cioè scrivibili da chiunque sul server: meglio dare la proprietà all'utente di PHP), chi fa gli aggiornamenti di sicurezza e il backup del server, compreso `content/` (vedi «Contenuti: il server è la fonte»).

## Contenuti: il server è la fonte

Da quando i testi si modificano dal pannello online, la versione vera di `content/` è **quella sul server**. Il `content/` di Git è il **contenuto di partenza**: serve ad avviare il sito in locale e a sviluppare, e non si aggiorna con le modifiche fatte dal pannello. Per questo può essere diverso dai testi del sito, ed è normale: per i testi attuali fanno fede il sito e il pannello.

**Backup:** non si fa da Git. Il backup di `content/` è quello del server SUPSI (da confermare con Kenan: vedi sotto).

**Sviluppare con i testi aggiornati (facoltativo):** scarica `/supsi_happy/docs/content/` dal server con FileZilla nella cartella `content/` locale. Non serve fare il commit di questi file.

**Mai al contrario:** il `content/` locale non si carica sul server, se non per una pagina nuova che online non esiste ancora. Così non si cancellano le modifiche fatte dal pannello.

## Se qualcosa si rompe online

Prima di tutto si guarda quali cartelle Kirby non riesce a scrivere: `https://happy.supsi.ch/api/system` (in `requirements`, `false` = non scrivibile). La cache non compare lì. Anche la pagina `/panel/installation`, quando il pannello ci rimanda, elenca le cartelle non scrivibili. In FileZilla si attivano le colonne *Permissions* e *Owner/Group* (tasto destro sull'intestazione): le cartelle in cui Kirby scrive devono essere `drwxrwxrwx`.

**Prima di toccare qualsiasi cartella:** scaricare `content/` e `site/accounts/` sul computer (con *Server → Force showing hidden files* attivo) e controllare che la scheda *Failed transfers* sia vuota.

| Sintomo | Cartella | Rimedio |
|---|---|---|
| Immagini mancanti (errore 500 sui file di `/media/…`) | `media` | Svuotarla o cancellarla, ricrearla vuota, `777` |
| Pannello che rimanda a `/panel/installation` | `site/sessions`, `site/accounts` | `sessions`: ricrearla vuota, `777`. `accounts`: **prima scaricarla** (contiene l'account e il file nascosto `.htpasswd`), ricrearla, ricaricarne il contenuto, `777` ricorsivo |
| Login che fallisce con «Cannot read properties of null (reading 'error')» | `site/cache` | Ricrearla vuota, `777` |
| Il pannello non salva («not writable») | `content` | ⚠️ Contiene i testi: prima scaricarne una copia, poi ricrearla, ricaricare la copia, `777` ricorsivo |
| «Login non valido» per tutti e il codice di «Password dimenticata» non arriva | `site/accounts/.logins` | Blocco per troppi tentativi: vedi «Nessuno riesce a entrare» qui sotto |

**«Ricrearla» in pratica:** se FileZilla risponde `Permission denied` al `777`, la cartella è di `nobody`. Non si cancella (anche la cancellazione può fallire): la si **rinomina** in `nome_old`, si crea una cartella nuova con il nome originale (risulta dell'utente SFTP) e la si mette a `777`. Per `accounts` e `content` si ricarica dentro il contenuto della copia appena scaricata (in FileZilla prima *Server → Force showing hidden files*, per non perdere `.htpasswd`) e si mette `777` ricorsivo. Le cartelle `_old` si tengono finché pannello e sito non sono verificati (login, salvataggio di un testo, caricamento di un'immagine, pagine del sito); `sessions`, `cache` e `media` non hanno bisogno di copia.

**Log degli errori:** il server tiene i log in `/supsi_happy/logs/` (fuori da `docs/`). `error.log` è il mese in corso, `error.log.1` il precedente, i `.gz` quelli più vecchi; gli `access.log` (le visite) non servono. Gli errori di Kirby riportano data, ora e cartella (es. `The session storage directory ".../site/sessions" is not writable`). Un errore compare solo quando qualcuno apre il pannello, quindi il log dice quando ci si è accorti del problema, non sempre quando è nato: per stringere si guardano le date dei file dentro la cartella (l'ultimo file scritto da Kirby è l'ultima volta che funzionava).

**Le altre cartelle in `/supsi_happy/`** (`conf`, `lib`, `site-data`, `docs-archive`, `tmp`) sono dell'hosting SUPSI, create con lo spazio il 4 settembre 2026: non si toccano.

### Nessuno riesce a entrare: il blocco dei tentativi

**Sintomi:** «Login non valido» per tutti, anche con la password giusta; il codice di «Password dimenticata» non arriva, senza errori. `api/system` invece è normale (`isOk: true`).

**Causa:** Kirby conta i tentativi nel file nascosto `site/accounts/.logins`, per email e per indirizzo di rete (IP). Contano le password sbagliate **e ogni richiesta del codice**, anche riuscita. Al trentesimo tentativo dallo stesso IP (`auth.trials`: 30 in `config.php`, 10 senza) blocca login e codici da quell'IP, in silenzio. Sul server di happy.supsi.ch i visitatori sembrano arrivare tutti dallo stesso IP (probabilmente il filtro SUPSI davanti al server), quindi **i tentativi di una sola persona bloccano tutti**. Il blocco dura `auth.timeout` secondi dall'ultimo tentativo contato (600 in `config.php`, 3600 senza); i tentativi fatti mentre si è bloccati non lo allungano, ma dopo la scadenza il conteggio riparte e chi riprova in tanti lo fa scattare di nuovo.

**Come si riconosce:** si scarica `site/accounts` (file nascosti visibili) e si apre `.logins`: in `by-ip` c'è un solo indirizzo con `trials` al limite, in `by-email` l'email di chi ha provato, e `time` è l'ora dell'ultimo tentativo (timestamp Unix). Prima si esclude una password sbagliata: il comando di «Password dimenticata» qui sopra, sul `.htpasswd` del backup, la verifica in locale senza contare tentativi.

**Rimedio:** si chiede a tutti di non provare più. Poi o si aspetta il timeout, o (subito) si rinomina `.logins` in `.logins_old` da FileZilla: Kirby riparte da zero, account e password restano. Si entra una persona alla volta; chi non ha la password fa **un solo** «Password dimenticata» e usa il codice entro 10 minuti.

**Episodio del 4 dicembre 2026:** il giorno dopo la creazione degli account della redazione, 10 tentativi con l'email di Cinzia (ultimo alle 10:03) hanno bloccato tutti. La password dell'amministratrice era giusta (verificata in locale); alle 10:36 si era ribloccato per i nuovi tentativi. Rinominato `.logins` in `.logins_old`: login riuscito subito.

### Episodio di novembre 2026

Il pannello rimandava a `/panel/installation`. Il 2 novembre alle 14:57 Kirby scriveva ancora in `site/sessions` (ultimi file di sessione); il 18 novembre `sessions`, `cache`, `accounts`, `content` e `media` erano tutte di `nobody` con permessi `575`/`2575` (non scrivibili da PHP). Nessuno del progetto le aveva toccate e Kirby non cambia i permessi delle cartelle esistenti: la causa probabile è un'operazione lato server, non confermata. Il sito pubblico funzionava, perché leggere non richiede permessi di scrittura. Il 20 novembre si è fatto il backup di `content` e `accounts` e si sono ricreate tutte e cinque le cartelle come descritto sopra.

**Se ricapita:** è la conferma che qualcosa sul server reimposta i permessi. Si annotano le date (cartelle e `error.log`), si ripete il rimedio e si chiede a SUPSI di dare le cartelle all'utente con cui gira PHP, invece del `777`. Per capire se è un problema del server o solo di questo sito, conviene chiedere anche ad altri progetti Kirby sullo stesso server.

Per leggere l'errore vero: in `site/config/config.php` **sul server** si mette per qualche minuto `'debug' => true`, si ricarica la pagina, e poi si ricarica il `config.php` del repository, che lo rispegne. Il debug mostra a tutti percorsi e dettagli del server: mai lasciarlo acceso.

Dopo un nuovo caricamento, se il sito sembra «scomposto», è il browser che usa ancora il CSS vecchio: si ricarica con `Cmd + Maiusc + R`.

## Controlli

`npm run check` esegue i controlli del CSS, dei contrasti e delle pagine (`scripts/`); serve PHP. Sulla pull request la CI controlla anche `composer.json` e la sintassi dei file PHP.
