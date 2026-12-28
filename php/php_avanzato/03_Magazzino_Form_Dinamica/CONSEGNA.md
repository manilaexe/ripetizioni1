# Creazione form dinamica e gestione magazzino

Si vuole realizzare una piattaforma per la gestione di un magazzino.

Tale piattaforma dovrà permettere l'inserimento di N articoli.

Ogni articolo è caratterizzato da un nome, codice, numeroArmadio, numeroStanza.

1) Prevedere dunque, una pagina iniziale (anche qui, un documento HTML o ancora meglio un file index.php) che chiede all'utente quanti articoli vuole inserire contemporaneamente.

2) Una pagina PHP che riceve il PARAMETRO POST N del numero di articoli da inserire contemporaneamente, e crea dinamicamente una FORM che contiene i gruppi di input necessari per inserire N articoli.

3a) Un file Articolo.php che descrive la classe Articolo, con attributi i campi codice, nome, numeroArmadio, numeroStanza, un costruttore e un metodo che restituisce una descrizione dell'articolo con formattazione HTML a piacere (un paragrafo, una lista, una tabella, a piacere).

3b) Una pagina PHP che riceve i parametri POST inerenti agli articoli inseriti nella pagina PHP descritta sopra. Questa pagina dovrà creare altrettanti oggetti Articolo coi dati ricevuti in input e stampare un riepilogo degli articoli inseriti tramite i metodi creati nel punto 3a.

Anche per la realizzazione del riepilogo è possibile usare le tabelle o altri elementi HTML.

SOLO DOPO AVER REALIZZATO IN MANIERA ESAUSTIVA I PUNTI 1, 2, 3:

4) modificare la form di inserimento degli articoli prevedendo la possibilità di scegliere la categoria dell'articolo tra: "elettronica", "casalinghi", "altro". Per fornire la scelta tra opzioni predefinite basta usare un menu a tendina. Andranno riprogettate, di conseguenza, anche altre parti dell'applicazione, e dovrà essere mostrato il nuovo campo nella tabella.

5) Modificare la form di inserimento degli articoli prevedendo la possibilità di scegliere il formato di output fra HTML e JSON. Nella pagina di output verificare l'esistenza del parametro POST "formato". Se esiste ed è == a "JSON", la pagina PHP non dovrà svolgere le funzioni richieste al Punto 3 ma dovrà creare un array associativo per poi convertirlo e restituirlo in formato JSON.

CONSIGLI (c'è un suggerimento pure grosso per un'altra possibile difficoltà):

durante la generazione della FORM dinamica si consiglia, al fine di poter leggere i parametri nella pagina PHP successiva, di dare un valore dinamico agli attributi "name" degli input. Si consideri il caso in cui l'utente voglia inserire 2 articoli, verrà generata una FORM che conterrà:

Articolo 1:

`nome: <input type="text" name="nome1"/>`

`codice: <input type="text" name="codice1"/>`

Articolo 2:

`nome: <input type="text" name="nome2"/>`

`codice: <input type="text" name="codice2"/>`

`<input type="hidden" value="N" name="N"/>`

`<input type="submit" value="inserisci"/>`

Nella pagina successiva potremmo utilizzare un ciclo: `$_POST["nome"+$i]` dove $i è la variabile del ciclo che va da 1 a `$_POST["N"]`.

Una volta terminato il lavoro, allegare qui in consegna il progetto esportato in un file compresso e rendere disponibile l'applicazione anche su Altervista.
