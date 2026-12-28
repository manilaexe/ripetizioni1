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
