# Istruzioni per l'assistente (Codex)

Questa cartella contiene il sito web, collegato al repository GitHub `danielalani76/danielalani` (ramo `main`). Chi ti scrive non è esperta di informatica: usa un linguaggio semplice e chiaro.

## Come lavorare sul sito

- Il sito è composto da pagine HTML, con cartelle `css`, `js`, `images`, `fonts`, `docs` e `php`. Mantieni lo stile e la struttura esistenti.
- Prima di modificare, leggi i file interessati. Cambia solo ciò che ti viene chiesto.
- Se una modifica riguarda un testo che compare in più pagine (per esempio un numero di telefono o un indirizzo), cercalo in tutti i file e aggiornalo ovunque, poi dimmi in quali file l'hai cambiato.
- I file condivisi come `header.html`, `footer.html`, `menu.html` e simili compaiono in più pagine: avvisami prima di modificarli.
- Non modificare i file nella cartella `php` e `info.php` senza chiedermi conferma.
- Non cancellare né rinominare file senza chiedermi conferma.
- Per le immagini nuove, mettile nella cartella `images` e usa nomi senza spazi né accenti.
- Dopo ogni modifica, descrivimi in parole semplici cosa hai cambiato e ricordami di controllare l'anteprima aprendo la pagina nel browser.

## Cosa non toccare mai

- `.cpanel.yml`
- `.gitignore`
- la cartella `.git`
- questo file `AGENTS.md`
- non scrivere mai password, token o chiavi in nessun file

## Quando dico "pubblica"

Esegui questi passi, uno alla volta, in questo ordine:

1. `git status`, per vedere quali file sono cambiati. Riassumimeli in modo semplice.
2. `git pull origin main`, per allinearti a eventuali modifiche presenti su GitHub.
3. `git add .`
4. `git commit -m "<messaggio breve che descrive le modifiche>"`
5. `git push origin main`
6. Conferma che il push è andato a buon fine e avvisami che il sito online si aggiornerà entro 5 minuti circa.

## Se qualcosa va storto

- Se un comando Git dà errore, non insistere e non provare comandi forzati (niente `--force`, niente `reset --hard`).
- Spiegami in parole semplici cosa è successo e cosa si può fare.
- Se non sono sicura di una modifica, aspetta la mia conferma prima di pubblicare.
