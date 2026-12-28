# Esercitazione di potenziamento su utilizzo degli oggetti e degli array associativiCompito

Si desidera costruire una libreria a supporto delle attività di un ospedale.

Dovranno essere prodotti un file Ospedale.php nel quale verranno testate le funzioni create in sequenza, ed eventuali altri file php creati a supporto o esplicitamente richiesti nei punti seguenti.

In particolare viene richiesto di:

1) Creare le seguenti classi in file .php separati:

Persona (proprietà pubbliche: nome, cognome);

Medico (proprietà pubbliche: nome, cognome, reparto; proprietà private: anni_servizio);

Paziente (proprietà pubbliche: nome, cognome, gravità, diagnosi);

Infermiere (proprietà pubbliche: nome, cognome, reparto, turno; proprietà private: anni_servizio);

Nel file Ospedale.php creare 2 persone, 2 medici, 2 pazienti e 2 infermieri con dati fittizi.

2) Creare un metodo getPresentazione() che restituisca la seguente stringa in base alle classi:

Persona restituisce "nome cognome" esempio "Mario Rossi";

Medico restituisce "Dott. nome cognome impiegato in reparto" esempio "Dott. Franco Franchi impiegato in chirurgia";

Paziente restituisce "Sig. nome cognome con diagnosi" esempio "Sig. Mattia Falcone con lieve frattura al setto nasale";

Infermiere restituisce "nome cognome impiegato in reparto di turno" esempio "Dipti Gutierrez impiegato in pronto soccorso di mattina";

Nel file Ospedale.php implementare del codice che restituisca tramite pagina HTML la visualizzazione dei dati degli oggetti creati in precedenza.

3) Creare un metodo toArray() per ogni classe, che immagazzini i dati PUBBLICI degli oggetti creati in un array associativo, contenente come chiave il nome della proprietà e come valore il suo contenuto. Cercare di riutilizzare il codice ove possibile.

Esempio:

```php
class Infermiere {
    public $nome;
    public $cognome;
    public $reparto;
    public $turno;
    private $anni_servizio;
}
```

```php
$x = new Infermiere();
$out = $x -> toArray();
```

restituirà, dopo i dovuti controlli:

```php
$out = ['nome' => "Dipti", 'cognome' => "Gutierrez", 'reparto' => "pronto soccorso", 'turno' => "mattina"]
```

In Ospedale.php stampare il contenuto dell'array generato da ogni oggetto creato nel punto 1.

4) Creare un'agenda che permetta di tracciare gli impegni di un Medico. Gli impegni possono essere riunioni con un altro medico, o visite di un paziente.

Gli impegni hanno inoltre una data, un luogo, una descrizione. In un'agenda deve essere possibile aggiungere impegni. Implementare una soluzione progettando le opportune classi e NON MODIFICANDO le classi esistenti (Medico, Persona, Paziente, Infermiere).

In Ospedale.php creare impegni ed aggiungerli all'agenda di un medico.

5) Generare una tabella riepilogativa che visualizzi gli impegni contenuti in agenda secondo questo layout:

Data, Visita/Riunione, Luogo, Descrizione, con chi si ha l'impegno.

In Ospedale.php stampare gli impegni dell'agenda creata nel punto 4.

6) Modificare i punti "4" e "5" in modo da permettere la presenza di riunioni con più di un medico o infermiere.
