# Login manager

Basandosi sull'esercitazione del controllo login (utilizzata anche nei due progetti precedenti), creare una classe che gestisca il modulo di login in maniera generica con gli opportuni metodi invocabili da qualsiasi pagina PHP che includa, appunto, la classe.

Fra i metodi avremo:

1) rendering della form di login: se non si è loggati mostra la form "Username" "Password" e pulsante "Accedi", se si è loggati mostra un pulsante "Disconnetti".

2) inserimento di username e password e successiva verifica con restituzione di un boolean di controllo;

3) metodo di logout;

4) metodi get e set per gestire lo stato loggato/non loggato;

5) adattare il progetto "Gestione ospedale" usando questa classe;

6) adattare il progetto "Gestione magazzino" usando questa classe.

Suggerimenti:

si potrebbe utilizzare una interfaccia (interface in PHP?) con questi metodi per poi implementarli in maniera diversa in futuro.

Il modulo può essere personalizzato come si vuole, tanto una volta reso generico può essere utilizzato in ogni progetto.

Al termine del lavoro, allegare il modulo in consegna qui su Moodle, e attivare i progetti ulteriormente modificati su Altervista.
