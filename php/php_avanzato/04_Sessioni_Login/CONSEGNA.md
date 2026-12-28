# Uso delle "sessioni" in PHP, form di login

Realizzare una pagina login.html (può anche essere un file PHP) che contenga una form con gli input adatti per effettuare un login. L'attributo action della form potrà essere valorizzato con una pagina di arrivo specifica, o con la pagina stessa di login, qualora fosse un file PHP come suggerito.

Si considerino gli esercizi precedenti, quello sulla gestione di un ospedale e quello sulla gestione di un magazzino, composti da diversi file PHP e documenti HTML.

L'idea è quella di adattare la form di login ai due progetti, in modo che vi siano esperienze d'uso diverse a seconda dell'accesso effettuato dagli utenti, a tal fine sarà necessario fare uso delle "sessioni".

Per esempio, qualora ci fosse una sessione attiva (condizione numero 1) e qualora la variabile di sessione "logged" (esempio) dovesse essere valorizzata a "true" (condizione numero 2), allora si potrà avere accesso alle funzioni base delle due applicazioni, l'esperienza utente insomma. Qualora invece dovesse essere ANCHE soddisfatta la condizione numero 3, ovvero una ulteriore variabile di sessione che indica all'applicazione che il login appena effettuato appartiene a un utente di tipo "admin", a quel punto si potrà avere accesso anche alle funzioni avanzate delle due applicazioni.

Nel caso della gestione dell'ospedale le funzioni avanzate potrebbero essere l'inserimento dei dati anagrafici di medici, infermieri e pazienti, e la gestione dei turni, mentre per l'utente normale si può solo prenotare la visita in base all'anagrafica e i turni esistenti.

Nel caso della gestione del magazzino le funzioni avanzate potrebbero essere l'inserimento dei prodotti, ovvero la form dinamica, e l'invio dei dati, mentre per l'utente normale è possibile la sola visualizzazione dell'inventario.

Chiaramente, per rendere l'esperienza di navigazione ottimale, dovranno essere previsti anche tutti gli altri casi in cui qualcosa non è andata a buon fine, tipo la sessione non ancora attiva (perché si sta accedendo a una pagina che ne richiede il controllo, ma non si è ancora "passati" dal login), o un errore nelle credenziali, e quindi l'accesso di un utente non esistente, e così via.

Prevedere anche la possibilità di effettuare il logout con un pulsantino, sarebbe bene renderizzarlo in tutte le pagine, magari in alto a destra, visualizzandolo quando c'è un login attivo.

Una volta terminato il lavoro, allegare qui in consegna i progetti esportati in due file compressi e rendere disponibili le due applicazioni anche su Altervista (creandone altre due, senza modificare quelle esistenti).

La documentazione (AHAHAH due sciocchezze) sull'utilizzo delle "sessioni" in PHP è reperibile qui.

Attenzione: il funzionamento dei "cookies" è del tutto analogo, in una prossima esercitazione sarà richiesto di ottenere la persistenza del login utilizzandoli in alternativa alle "sessioni".
