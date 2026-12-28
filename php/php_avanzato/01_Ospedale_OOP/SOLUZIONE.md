# Esercizio 1 — Soluzione commentata (Ospedale OOP)

[← Torna al README](../README.md) · [Consegna originale](./CONSEGNA.md)

> **Requisiti:** PHP 8.0+ (per union type e proprietà tipizzate).

## 1. Architettura del progetto

Per soddisfare tutti i punti (`1 → 6`) senza duplicare codice e senza modificare le classi base quando si introduce l'agenda, il progetto separa la gerarchia delle persone da quella degli impegni:

| File | Ruolo | Punti coperti |
| :--- | :--- | :---: |
| [Persona.php](./Persona.php) | Classe base con proprietà pubbliche `$nome` e `$cognome`, `getPresentazione()`, `toArray()`. | 1, 2, 3 |
| [Medico.php](./Medico.php) | Estende `Persona`; aggiunge `$reparto` (public) e `$anni_servizio` (private). | 1, 2, 3 |
| [Paziente.php](./Paziente.php) | Estende `Persona`; aggiunge `$gravità` e `$diagnosi` (public). | 1, 2, 3 |
| [Infermiere.php](./Infermiere.php) | Estende `Persona`; aggiunge `$reparto`, `$turno` (public) e `$anni_servizio` (private). | 1, 2, 3 |
| [Impegno.php](./Impegno.php) | Classe astratta base per gli impegni in agenda (data, luogo, descrizione). | 4, 5, 6 |
| [Visita.php](./Visita.php) | Estende `Impegno`; rappresenta una visita a un singolo `Paziente`. | 4, 5 |
| [Riunione.php](./Riunione.php) | Estende `Impegno`; accetta un singolo `Medico`/`Infermiere` o un array multiplo. | 4, 5, 6 |
| [Agenda.php](./Agenda.php) | Collega un `Medico` alla lista dei suoi `Impegno` e genera la tabella HTML. | 4, 5, 6 |
| [Ospedale.php](./Ospedale.php) | Script di test completo con output HTML per tutti i punti in sequenza. | 1–6 |

> [!TIP]
> **Scelte progettuali chiave:**
> - **Riutilizzo in `toArray()` (Punto 3):** le sottoclassi richiamano `array_merge(parent::toArray(), [...])` senza riscrivere `'nome'` e `'cognome'`. La proprietà privata `$anni_servizio` resta intenzionalmente esclusa.
> - **Classi esistenti non modificate (Punto 4):** `Persona`, `Medico`, `Paziente` e `Infermiere` restano intatte; `Agenda` usa la composizione.

## 2. Codice sorgente commentato

### [Persona.php](./Persona.php)

```php
<?php
/**
 * File: Persona.php
 * Classe base che rappresenta una persona generica.
 * Tutte le altre figure dell'ospedale (Medico, Paziente, Infermiere)
 * ereditano da questa classe per riutilizzare proprietà e metodi comuni.
 */
class Persona
{
    // Proprietà pubbliche richieste dalla consegna
    public string $nome;
    public string $cognome;

    /**
     * Costruttore: inizializza nome e cognome dell'oggetto.
     * Usare il costruttore evita di dimenticare di impostare le proprietà.
     */
    public function __construct(string $nome, string $cognome)
    {
        $this->nome = $nome;
        $this->cognome = $cognome;
    }

    /**
     * Punto 2: restituisce la presentazione "nome cognome"
     * Esempio: "Mario Rossi"
     */
    public function getPresentazione(): string
    {
        return "{$this->nome} {$this->cognome}";
    }

    /**
     * Punto 3: converte le proprietà PUBBLICHE in array associativo.
     * Le sottoclassi richiameranno parent::toArray() per riutilizzare questo codice.
     */
    public function toArray(): array
    {
        return [
            'nome' => $this->nome,
            'cognome' => $this->cognome,
        ];
    }
}
```

### [Medico.php](./Medico.php)

```php
<?php
/**
 * File: Medico.php
 * Rappresenta un medico. Estende Persona per ereditare $nome e $cognome.
 */
require_once __DIR__ . '/Persona.php';

class Medico extends Persona
{
    // Proprietà pubblica aggiuntiva
    public string $reparto;

    // Proprietà PRIVATA: accessibile solo dentro la classe Medico.
    // NON dovrà comparire nell'array restituito da toArray().
    private int $anni_servizio;

    /**
     * Costruttore: richiama il costruttore di Persona con parent::__construct()
     * e inizializza le proprietà specifiche del Medico.
     */
    public function __construct(string $nome, string $cognome, string $reparto, int $anni_servizio)
    {
        parent::__construct($nome, $cognome);
        $this->reparto = $reparto;
        $this->anni_servizio = $anni_servizio;
    }

    /**
     * Getter opzionale per leggere gli anni di servizio in modo controllato
     * dall'esterno, senza rendere pubblica la proprietà.
     */
    public function getAnniServizio(): int
    {
        return $this->anni_servizio;
    }

    /**
     * Punto 2: override di getPresentazione().
     * Formato: "Dott. nome cognome impiegato in reparto"
     * Esempio: "Dott. Franco Franchi impiegato in chirurgia"
     */
    public function getPresentazione(): string
    {
        return "Dott. " . parent::getPresentazione() . " impiegato in {$this->reparto}";
    }

    /**
     * Punto 3: riutilizza parent::toArray() e aggiunge solo le proprietà PUBBLICHE.
     * $anni_servizio è escluso intenzionalmente perché private.
     */
    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'reparto' => $this->reparto,
        ]);
    }
}
```

> [!NOTE]
> Il metodo `getAnniServizio()` è facoltativo e consente la lettura controllata della proprietà privata senza esporla in `toArray()`.

### [Paziente.php](./Paziente.php)

```php
<?php
/**
 * File: Paziente.php
 * Rappresenta un paziente. Estende Persona per ereditare $nome e $cognome.
 */
require_once __DIR__ . '/Persona.php';

class Paziente extends Persona
{
    // Proprietà pubbliche richieste dalla consegna.
    // Nota: in PHP gli identificatori UTF-8 come $gravità sono sintatticamente validi
    // e rispettano alla lettera il testo della consegna. In progetti reali si preferisce
    // spesso evitare accenti nei nomi di variabili/proprietà ($gravita) per comodità.
    public string $gravità;
    public string $diagnosi;

    public function __construct(string $nome, string $cognome, string $gravità, string $diagnosi)
    {
        parent::__construct($nome, $cognome);
        $this->gravità = $gravità;
        $this->diagnosi = $diagnosi;
    }

    /**
     * Punto 2: override di getPresentazione().
     * Formato: "Sig. nome cognome con diagnosi"
     * Esempio: "Sig. Mattia Falcone con lieve frattura al setto nasale"
     */
    public function getPresentazione(): string
    {
        return "Sig. " . parent::getPresentazione() . " con {$this->diagnosi}";
    }

    /**
     * Punto 3: riutilizza parent::toArray() e aggiunge le proprietà pubbliche specifiche.
     */
    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'gravità' => $this->gravità,
            'diagnosi' => $this->diagnosi,
        ]);
    }
}
```

> [!NOTE]
> In PHP 8 gli accenti nei nomi di proprietà (`$gravità`) sono sintatticamente validi; in produzione si preferisce comunque ASCII (`$gravita`).

### [Infermiere.php](./Infermiere.php)

```php
<?php
/**
 * File: Infermiere.php
 * Rappresenta un infermiere. Estende Persona per ereditare $nome e $cognome.
 */
require_once __DIR__ . '/Persona.php';

class Infermiere extends Persona
{
    // Proprietà pubbliche richieste
    public string $reparto;
    public string $turno;

    // Proprietà privata: NON verrà restituita da toArray()
    private int $anni_servizio;

    public function __construct(
        string $nome,
        string $cognome,
        string $reparto,
        string $turno,
        int $anni_servizio
    ) {
        parent::__construct($nome, $cognome);
        $this->reparto = $reparto;
        $this->turno = $turno;
        $this->anni_servizio = $anni_servizio;
    }

    /**
     * Getter per accedere in sola lettura alla proprietà privata $anni_servizio.
     */
    public function getAnniServizio(): int
    {
        return $this->anni_servizio;
    }

    /**
     * Punto 2: override di getPresentazione().
     * Formato: "nome cognome impiegato in reparto di turno"
     * Esempio: "Dipti Gutierrez impiegato in pronto soccorso di mattina"
     */
    public function getPresentazione(): string
    {
        return parent::getPresentazione() . " impiegato in {$this->reparto} di {$this->turno}";
    }

    /**
     * Punto 3: riutilizza parent::toArray() e aggiunge solo proprietà pubbliche.
     * Esempio di output:
     * ['nome' => "Dipti", 'cognome' => "Gutierrez", 'reparto' => "pronto soccorso", 'turno' => "mattina"]
     */
    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'reparto' => $this->reparto,
            'turno' => $this->turno,
        ]);
    }
}
```

### [Impegno.php](./Impegno.php)

```php
<?php
/**
 * File: Impegno.php
 * Punto 4: classe astratta base per rappresentare un impegno generico in agenda.
 * NOTA IMPORTANTE: progettata SENZA modificare Persona, Medico, Paziente, Infermiere.
 */
abstract class Impegno
{
    public string $data;
    public string $luogo;
    public string $descrizione;

    public function __construct(string $data, string $luogo, string $descrizione)
    {
        $this->data = $data;
        $this->luogo = $luogo;
        $this->descrizione = $descrizione;
    }

    /**
     * Restituisce il tipo di impegno ("Visita" o "Riunione").
     * Deve essere implementato da ogni sottoclasse concreta.
     */
    abstract public function getTipo(): string;

    /**
     * Restituisce una stringa leggibile con chi partecipa all'impegno.
     * Consente all'Agenda di stampare la tabella in modo polimorfico.
     */
    abstract public function getDescrizionePartecipanti(): string;
}
```

### [Visita.php](./Visita.php)

```php
<?php
/**
 * File: Visita.php
 * Punto 4: rappresenta una visita a un singolo Paziente.
 */
require_once __DIR__ . '/Impegno.php';
require_once __DIR__ . '/Paziente.php';

class Visita extends Impegno
{
    public Paziente $paziente;

    public function __construct(string $data, string $luogo, string $descrizione, Paziente $paziente)
    {
        parent::__construct($data, $luogo, $descrizione);
        $this->paziente = $paziente;
    }

    public function getTipo(): string
    {
        return 'Visita';
    }

    public function getDescrizionePartecipanti(): string
    {
        return $this->paziente->getPresentazione();
    }
}
```

### [Riunione.php](./Riunione.php)

```php
<?php
/**
 * File: Riunione.php
 * Punti 4 e 6: rappresenta una riunione con uno o più Medici e/o Infermieri.
 *
 * Come evolve dal punto 4 al punto 6:
 * - Nel punto 4 bastava un singolo parametro `Medico $collega`.
 * - Nel punto 6 accettiamo un array `$partecipanti` contenente oggetti Medico o Infermiere
 *   (anche uno solo! Così la stessa classe funziona sia per il punto 4 che per il punto 6).
 */
require_once __DIR__ . '/Impegno.php';
require_once __DIR__ . '/Medico.php';
require_once __DIR__ . '/Infermiere.php';

class Riunione extends Impegno
{
    /** @var array<int, Medico|Infermiere> */
    private array $partecipanti = [];

    /**
     * @param array<int, Medico|Infermiere>|Medico|Infermiere $partecipanti
     * Accetta sia un singolo Medico/Infermiere sia un array di Medici e/o Infermieri.
     */
    public function __construct(string $data, string $luogo, string $descrizione, array|Medico|Infermiere $partecipanti)
    {
        parent::__construct($data, $luogo, $descrizione);

        // Normalizziamo il parametro in un array e verifichiamo ogni elemento
        $lista = is_array($partecipanti) ? $partecipanti : [$partecipanti];
        foreach ($lista as $p) {
            $this->aggiungiPartecipante($p);
        }
    }

    /**
     * Aggiunge un singolo partecipante (Medico o Infermiere) alla riunione.
     * Il type hint union `Medico|Infermiere` garantisce in PHP 8 che non vengano
     * inseriti per errore oggetti non consentiti (es. Paziente o stringhe).
     */
    public function aggiungiPartecipante(Medico|Infermiere $partecipante): void
    {
        $this->partecipanti[] = $partecipante;
    }

    /** @return array<int, Medico|Infermiere> */
    public function getPartecipanti(): array
    {
        return $this->partecipanti;
    }

    public function getTipo(): string
    {
        return 'Riunione';
    }

    /**
     * Restituisce tutti i partecipanti separati da un a capo (o virgola/lista HTML),
     * riutilizzando il metodo getPresentazione() di ciascun oggetto.
     */
    public function getDescrizionePartecipanti(): string
    {
        $nomi = [];
        foreach ($this->partecipanti as $partecipante) {
            $etichetta = ($partecipante instanceof Infermiere) ? 'Inf. ' : '';
            $nomi[] = $etichetta . $partecipante->getPresentazione();
        }
        return implode('; ', $nomi);
    }
}
```

> [!NOTE]
> Dal punto 4 al punto 6 l'unica modifica è il parametro union `array|Medico|Infermiere` nel costruttore: accetta un singolo collega (punto 4) oppure più medici e infermieri insieme (punto 6).

### [Agenda.php](./Agenda.php)

```php
<?php
/**
 * File: Agenda.php
 * Punti 4, 5 e 6: gestisce l'agenda degli impegni di uno specifico Medico.
 * Nessuna modifica è richiesta alle classi Persona, Medico, Paziente, Infermiere.
 */
require_once __DIR__ . '/Medico.php';
require_once __DIR__ . '/Impegno.php';

class Agenda
{
    public Medico $medico;

    /** @var Impegno[] */
    private array $impegni = [];

    public function __construct(Medico $medico)
    {
        $this->medico = $medico;
    }

    /**
     * Aggiunge un impegno (Visita o Riunione) all'agenda del medico.
     */
    public function aggiungiImpegno(Impegno $impegno): void
    {
        $this->impegni[] = $impegno;
    }

    /** @return Impegno[] */
    public function getImpegni(): array
    {
        return $this->impegni;
    }

    /**
     * Punto 5 (e punto 6): genera la tabella HTML riepilogativa con layout:
     * Data | Visita/Riunione | Luogo | Descrizione | Con chi si ha l'impegno
     */
    public function generaTabellaHTML(): string
    {
        $html = '<table>';
        $html .= '<thead><tr>';
        $html .= '<th>Data</th>';
        $html .= '<th>Visita/Riunione</th>';
        $html .= '<th>Luogo</th>';
        $html .= '<th>Descrizione</th>';
        $html .= '<th>Con chi si ha l\'impegno</th>';
        $html .= '</tr></thead><tbody>';

        if (empty($this->impegni)) {
            $html .= '<tr><td colspan="5">Nessun impegno registrato in agenda.</td></tr>';
        } else {
            foreach ($this->impegni as $impegno) {
                $html .= '<tr>';
                $html .= '<td>' . htmlspecialchars($impegno->data) . '</td>';
                $html .= '<td>' . htmlspecialchars($impegno->getTipo()) . '</td>';
                $html .= '<td>' . htmlspecialchars($impegno->luogo) . '</td>';
                $html .= '<td>' . htmlspecialchars($impegno->descrizione) . '</td>';
                $html .= '<td>' . htmlspecialchars($impegno->getDescrizionePartecipanti()) . '</td>';
                $html .= '</tr>';
            }
        }

        $html .= '</tbody></table>';
        return $html;
    }
}
```

### [Ospedale.php](./Ospedale.php)

```php
<?php
/**
 * File: Ospedale.php
 * Pagina principale che testa in sequenza tutti i punti dell'esercitazione (1 -> 6).
 */
require_once __DIR__ . '/Persona.php';
require_once __DIR__ . '/Medico.php';
require_once __DIR__ . '/Paziente.php';
require_once __DIR__ . '/Infermiere.php';
require_once __DIR__ . '/Impegno.php';
require_once __DIR__ . '/Visita.php';
require_once __DIR__ . '/Riunione.php';
require_once __DIR__ . '/Agenda.php';

// =========================================================================
// PUNTO 1: Creazione di 2 persone, 2 medici, 2 pazienti, 2 infermieri
// =========================================================================
$persona1 = new Persona('Mario', 'Rossi');
$persona2 = new Persona('Lucia', 'Bianchi');

$medico1 = new Medico('Franco', 'Franchi', 'chirurgia', 15);
$medico2 = new Medico('Elena', 'Verdi', 'cardiologia', 9);

$paziente1 = new Paziente('Mattia', 'Falcone', 'bassa', 'lieve frattura al setto nasale');
$paziente2 = new Paziente('Chiara', 'Neri', 'alta', 'aritmia cardiaca in osservazione');

$infermiere1 = new Infermiere('Dipti', 'Gutierrez', 'pronto soccorso', 'mattina', 6);
$infermiere2 = new Infermiere('Marco', 'Esposito', 'chirurgia', 'notte', 12);

// Raccogliamo tutti gli oggetti in un array per iterarli comodamente nei punti 2 e 3
$tutti = [$persona1, $persona2, $medico1, $medico2, $paziente1, $paziente2, $infermiere1, $infermiere2];

// =========================================================================
// PUNTO 4 e PUNTO 6: Creazione agenda per il Dott. Franco Franchi
// =========================================================================
$agendaFranchi = new Agenda($medico1);

// Impegno 1: Visita a un paziente
$visita1 = new Visita(
    '2026-03-10 09:30',
    'Ambulatorio 2 - Chirurgia',
    'Controllo post-riduzione frattura',
    $paziente1
);

// Impegno 2: Riunione con un singolo altro medico (compatibile con il punto 4)
$riunioneSingola = new Riunione(
    '2026-03-10 11:00',
    'Sala Riunioni A',
    'Consulto pre-operatorio',
    $medico2
);

// Impegno 3 (Punto 6): Riunione con più medici e infermieri insieme
$riunioneMulti = new Riunione(
    '2026-03-11 14:00',
    'Sala Conferenze Piano 1',
    'Coordinamento turni e casi urgenti',
    [$medico2, $infermiere1, $infermiere2]
);

$agendaFranchi->aggiungiImpegno($visita1);
$agendaFranchi->aggiungiImpegno($riunioneSingola);
$agendaFranchi->aggiungiImpegno($riunioneMulti);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ospedale - Esercitazione OOP in PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        h1, h2 { color: #0f3a5d; }
        .card { background: #fff; padding: 16px 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background: #1e4b73; color: #fff; }
        tr:nth-child(even) td { background: #f8fafc; }
        pre { background: #f1f5f9; padding: 10px; border-left: 4px solid #1e4b73; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Gestione Ospedale - Test OOP</h1>

    <!-- PUNTO 2: Presentazione HTML degli oggetti -->
    <div class="card">
        <h2>Punto 2 - Presentazione degli oggetti (getPresentazione)</h2>
        <table>
            <thead>
                <tr><th>Classe</th><th>Presentazione</th></tr>
            </thead>
            <tbody>
                <?php foreach ($tutti as $oggetto): ?>
                    <tr>
                        <td><?= htmlspecialchars(get_class($oggetto)) ?></td>
                        <td><?= htmlspecialchars($oggetto->getPresentazione()) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- PUNTO 3: Contenuto degli array associativi generati da toArray() -->
    <div class="card">
        <h2>Punto 3 - Esportazione proprietà pubbliche (toArray)</h2>
        <p><em>Nota: la proprietà privata <code>$anni_servizio</code> di Medico e Infermiere non compare nell'array.</em></p>
        <?php foreach ($tutti as $oggetto): ?>
            <strong><?= htmlspecialchars(get_class($oggetto)) ?> (<?= htmlspecialchars($oggetto->nome . ' ' . $oggetto->cognome) ?>):</strong>
            <pre><?= htmlspecialchars(print_r($oggetto->toArray(), true)) ?></pre>
        <?php endforeach; ?>
    </div>

    <!-- PUNTI 4, 5 e 6: Tabella riepilogativa dell'agenda -->
    <div class="card">
        <h2>Punti 4, 5 e 6 - Agenda di <?= htmlspecialchars($agendaFranchi->medico->getPresentazione()) ?></h2>
        <?= $agendaFranchi->generaTabellaHTML() ?>
    </div>
</body>
</html>
```

## 3. Come testare

- [ ] Avvia XAMPP o `php -S localhost:8000` dentro questa cartella e apri `Ospedale.php`.
- [ ] Verifica che `$anni_servizio` **non** compaia nei `print_r()` del Punto 3.
- [ ] Verifica che la tabella dell'agenda mostri la visita al paziente, la riunione singola e la riunione multi-partecipante.
