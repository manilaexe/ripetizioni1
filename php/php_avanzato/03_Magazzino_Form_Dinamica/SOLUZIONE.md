# Esercizio 3 — Soluzione commentata (Form dinamica e magazzino)

[← Torna al README](../README.md) · [Consegna originale](./CONSEGNA.md)

## 1. Flusso dei dati e struttura

| Step / File | Responsabilità | Parametri principali |
| :--- | :--- | :--- |
| 1. [index.php](./index.php) | Chiede all'utente quanti articoli `N` inserire contemporaneamente. | `POST → N` |
| 2. [form_articoli.php](./form_articoli.php) | Genera dinamicamente `N` gruppi di input + `<select>` categoria + scelta formato. | `POST → nome1..N, codice1..N, numeroArmadio1..N, numeroStanza1..N, categoria1..N, N, formato` |
| 3a. [Articolo.php](./Articolo.php) | Classe OOP con proprietà, costruttore, `toHTMLRow()` e `toArray()`. | `codice`, `nome`, `numeroArmadio`, `numeroStanza`, `categoria` |
| 3b–5. [riepilogo.php](./riepilogo.php) | Se `formato == JSON` restituisce JSON puro; altrimenti stampa tabella HTML tramite `Articolo`. | `Content-Type: application/json` oppure HTML |

> [!WARNING]
> **Attenzione al suggerimento nella consegna:** in PHP le stringhe si concatenano con il **punto (`.`)**, **non** con `+`! Si scrive quindi `$_POST['nome' . $i]`, non `$_POST['nome' + $i]`.
> Inoltre, nel Punto 5, `header('Content-Type: application/json; charset=utf-8')` va chiamato **prima** di qualsiasi output HTML o spazio bianco.

## 2. Evoluzione incrementale

- **Punti 1–3b:** nella versione base `Articolo.php` non aveva `$categoria` e `form_articoli.php` non aveva i menu `<select>` per categoria e formato.
- **Punto 4:** aggiunto il campo `categoria` (`elettronica`, `casalinghi`, `altro`) in `Articolo`, nella form dinamica, nella validazione server-side con `in_array()` e nella tabella riepilogativa.
- **Punto 5:** se `$_POST['formato'] === 'JSON'`, `riepilogo.php` costruisce direttamente un array associativo, lo converte con `json_encode(..., JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)` e termina con `exit`.

## 3. Codice sorgente commentato

### [Articolo.php](./Articolo.php)

```php
<?php
/**
 * File: Articolo.php
 * Punti 3a e 4: descrive la classe Articolo.
 * Nel punto 3a aveva: $codice, $nome, $numeroArmadio, $numeroStanza.
 * Nel punto 4 è stato aggiunto l'attributo $categoria ("elettronica", "casalinghi", "altro").
 */
class Articolo
{
    public string $codice;
    public string $nome;
    public int $numeroArmadio;
    public int $numeroStanza;
    public string $categoria; // Aggiunto nel punto 4

    public function __construct(
        string $codice,
        string $nome,
        int $numeroArmadio,
        int $numeroStanza,
        string $categoria = 'altro'
    ) {
        $this->codice = $codice;
        $this->nome = $nome;
        $this->numeroArmadio = $numeroArmadio;
        $this->numeroStanza = $numeroStanza;
        $this->categoria = $categoria;
    }

    /**
     * Punto 3a (+ punto 4): restituisce la descrizione HTML dell'articolo
     * come riga di tabella <tr>...</tr>, con escaping contro XSS.
     */
    public function toHTMLRow(): string
    {
        return '<tr>'
            . '<td>' . htmlspecialchars($this->codice) . '</td>'
            . '<td>' . htmlspecialchars($this->nome) . '</td>'
            . '<td>' . htmlspecialchars($this->categoria) . '</td>'
            . '<td>' . htmlspecialchars((string)$this->numeroArmadio) . '</td>'
            . '<td>' . htmlspecialchars((string)$this->numeroStanza) . '</td>'
            . '</tr>';
    }

    /**
     * Punto 5: converte l'articolo in array associativo pronto per json_encode().
     */
    public function toArray(): array
    {
        return [
            'codice' => $this->codice,
            'nome' => $this->nome,
            'categoria' => $this->categoria,
            'numeroArmadio' => $this->numeroArmadio,
            'numeroStanza' => $this->numeroStanza,
        ];
    }
}
```

### [index.php](./index.php)

```php
<?php
/**
 * File: index.php
 * Punto 1: chiede all'utente quanti articoli (N) vuole inserire contemporaneamente.
 */
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Magazzino - Numero articoli</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .card { background: #fff; padding: 20px; border-radius: 8px; max-width: 480px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        button { margin-top: 14px; padding: 10px 16px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Gestione Magazzino</h1>
        <form action="form_articoli.php" method="POST">
            <label for="N">Quanti articoli vuoi inserire contemporaneamente?</label>
            <input type="number" id="N" name="N" min="1" max="50" value="2" required>
            <button type="submit">Genera form di inserimento</button>
        </form>
    </div>
</body>
</html>
```

### [form_articoli.php](./form_articoli.php)

```php
<?php
/**
 * File: form_articoli.php
 * Punto 2: riceve il parametro POST "N" e genera dinamicamente la form per N articoli.
 * Punto 4: include la <select> per scegliere la categoria (elettronica, casalinghi, altro).
 * Punto 5: include la scelta del formato di output (HTML o JSON).
 */
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['N'])) {
    header('Location: index.php');
    exit;
}

// Convertiamo in intero e controlliamo che sia compreso in un intervallo valido
$N = (int)$_POST['N'];
if ($N < 1) {
    $N = 1;
} elseif ($N > 50) {
    $N = 50; // Limite prudenziale per evitare form enormi
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Inserimento di <?= $N ?> articoli</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .articolo { background: #fff; padding: 16px; border-radius: 8px; margin-bottom: 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        .row { display: flex; flex-wrap: wrap; gap: 12px; }
        .field { flex: 1 1 180px; }
        label { display: block; font-size: 0.9em; font-weight: bold; margin-bottom: 4px; }
        input, select { width: 100%; padding: 7px; box-sizing: border-box; }
        .footer-box { background: #eef4fa; padding: 14px; border-radius: 8px; margin-top: 14px; }
        button { margin-top: 12px; padding: 10px 18px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Inserimento dati per <?= $N ?> articoli</h1>

    <form action="riepilogo.php" method="POST">
        <?php for ($i = 1; $i <= $N; $i++): ?>
            <div class="articolo">
                <h3>Articolo <?= $i ?></h3>
                <div class="row">
                    <div class="field">
                        <label for="nome<?= $i ?>">Nome:</label>
                        <!-- Usiamo attributi name dinamici: nome1, nome2, ... -->
                        <input type="text" id="nome<?= $i ?>" name="nome<?= $i ?>" required>
                    </div>
                    <div class="field">
                        <label for="codice<?= $i ?>">Codice:</label>
                        <input type="text" id="codice<?= $i ?>" name="codice<?= $i ?>" required>
                    </div>
                    <div class="field">
                        <label for="armadio<?= $i ?>">Numero Armadio:</label>
                        <input type="number" id="armadio<?= $i ?>" name="numeroArmadio<?= $i ?>" min="1" required>
                    </div>
                    <div class="field">
                        <label for="stanza<?= $i ?>">Numero Stanza:</label>
                        <input type="number" id="stanza<?= $i ?>" name="numeroStanza<?= $i ?>" min="1" required>
                    </div>
                    <div class="field">
                        <!-- Punto 4: Menu a tendina per la categoria -->
                        <label for="categoria<?= $i ?>">Categoria:</label>
                        <select id="categoria<?= $i ?>" name="categoria<?= $i ?>" required>
                            <option value="elettronica">elettronica</option>
                            <option value="casalinghi">casalinghi</option>
                            <option value="altro">altro</option>
                        </select>
                    </div>
                </div>
            </div>
        <?php endfor; ?>

        <!-- Campo nascosto necessario per sapere nella pagina successiva quanti cicli fare -->
        <input type="hidden" name="N" value="<?= $N ?>">

        <!-- Punto 5: Scelta del formato di output (HTML o JSON) -->
        <div class="footer-box">
            <label for="formato">Formato di output desiderato:</label>
            <select id="formato" name="formato" style="max-width: 240px;">
                <option value="HTML">HTML (tabella riepilogativa)</option>
                <option value="JSON">JSON (risposta strutturata)</option>
            </select>
            <br>
            <button type="submit">Invia articoli</button>
        </div>
    </form>
    <p><a href="index.php">&larr; Cambia numero di articoli</a></p>
</body>
</html>
```

### [riepilogo.php](./riepilogo.php)

```php
<?php
/**
 * File: riepilogo.php
 * Punti 3b, 4 e 5: riceve i dati POST degli N articoli.
 * - Se formato == "JSON" (Punto 5): restituisce solo l'array associativo convertito in JSON.
 * - Altrimenti (Punti 3b e 4): crea oggetti Articolo e stampa la tabella HTML riepilogativa.
 */
require_once __DIR__ . '/Articolo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['N'])) {
    header('Location: index.php');
    exit;
}

$N = (int)$_POST['N'];
$categorieAmmesse = ['elettronica', 'casalinghi', 'altro'];

// Controlliamo se il formato richiesto è JSON (Punto 5)
$formato = isset($_POST['formato']) ? strtoupper(trim($_POST['formato'])) : 'HTML';

if ($formato === 'JSON') {
    // Non creiamo l'output HTML: costruiamo direttamente l'array associativo per il JSON
    $datiJson = [];

    for ($i = 1; $i <= $N; $i++) {
        // NOTA: in PHP le stringhe si concatenano con il punto (.), NON con +!
        $categoria = $_POST['categoria' . $i] ?? 'altro';
        if (!in_array($categoria, $categorieAmmesse, true)) {
            $categoria = 'altro';
        }

        $datiJson[] = [
            'codice' => trim($_POST['codice' . $i] ?? ''),
            'nome' => trim($_POST['nome' . $i] ?? ''),
            'categoria' => $categoria,
            'numeroArmadio' => (int)($_POST['numeroArmadio' . $i] ?? 0),
            'numeroStanza' => (int)($_POST['numeroStanza' . $i] ?? 0),
        ];
    }

    // Impostiamo l'header corretto prima di stampare qualsiasi carattere
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'totaleArticoli' => count($datiJson),
        'articoli' => $datiJson,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Altrimenti: percorso HTML (Punti 3b e 4) - creiamo oggetti Articolo
$articoli = [];
for ($i = 1; $i <= $N; $i++) {
    $nome = trim($_POST['nome' . $i] ?? '');
    $codice = trim($_POST['codice' . $i] ?? '');
    $numeroArmadio = (int)($_POST['numeroArmadio' . $i] ?? 0);
    $numeroStanza = (int)($_POST['numeroStanza' . $i] ?? 0);
    $categoria = $_POST['categoria' . $i] ?? 'altro';

    if (!in_array($categoria, $categorieAmmesse, true)) {
        $categoria = 'altro';
    }

    $articoli[] = new Articolo($codice, $nome, $numeroArmadio, $numeroStanza, $categoria);
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Riepilogo articoli inseriti</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 9px 10px; text-align: left; }
        th { background: #1e4b73; color: #fff; }
        tr:nth-child(even) td { background: #f8fafc; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Riepilogo Magazzino (<?= count($articoli) ?> articoli inseriti)</h1>
        <table>
            <thead>
                <tr>
                    <th>Codice</th>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>N. Armadio</th>
                    <th>N. Stanza</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articoli as $articolo): ?>
                    <?= $articolo->toHTMLRow() ?>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p style="margin-top: 16px;"><a href="index.php">&larr; Inserisci altri articoli</a></p>
    </div>
</body>
</html>
```

## 4. Casi di test consigliati

- [ ] Genera una form per `N = 3` articoli e verifica l'output in formato **HTML**.
- [ ] Ripeti scegliendo **JSON** e verifica che la risposta contenga `Content-Type: application/json` valido.
