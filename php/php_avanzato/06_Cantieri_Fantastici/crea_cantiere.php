<?php
/**
 * File: crea_cantiere.php
 * Accessibile solo agli utenti loggati con ruolo "capocantiere".
 * Salva il nuovo cantiere in $_SESSION['cantieri'].
 */
require_once __DIR__ . '/config.php';
richiediCapocantiere($auth);

$errore = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $capoCantiere = trim($_POST['capoCantiere'] ?? '');
    $indirizzo = trim($_POST['indirizzo'] ?? '');
    $stato = trim($_POST['statoAvanzamentoLavori'] ?? '');
    $cliente = trim($_POST['cliente'] ?? '');

    if ($capoCantiere === '' || $indirizzo === '' || $stato === '' || $cliente === '') {
        $errore = 'Compila tutti i campi obbligatori del cantiere.';
    } else {
        $_SESSION['cantieri'][] = [
            'capoCantiere' => $capoCantiere,
            'indirizzo' => $indirizzo,
            'statoAvanzamentoLavori' => $stato,
            'cliente' => $cliente,
        ];
        header('Location: index.php?salvato=cantiere');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Crea Cantiere - 5Ain costruzioni fantastiche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <strong>Nuovo Cantiere</strong>
        <div>
            <a href="index.php">Home</a>
            <a href="crea_sopralluogo.php">crea sopralluogo</a>
            <a href="logout.php" class="logout">LOGOUT</a>
        </div>
    </div>

    <div class="card">
        <h2>Inserisci un nuovo cantiere</h2>
        <?php if ($errore !== ''): ?><div class="errore"><?= htmlspecialchars($errore) ?></div><?php endif; ?>

        <form action="crea_cantiere.php" method="POST">
            <label for="capoCantiere">Capo cantiere</label>
            <input type="text" id="capoCantiere" name="capoCantiere" required>

            <label for="indirizzo">Indirizzo</label>
            <input type="text" id="indirizzo" name="indirizzo" required>

            <label for="statoAvanzamentoLavori">Stato avanzamento lavori</label>
            <select id="statoAvanzamentoLavori" name="statoAvanzamentoLavori" required>
                <option value="Pianificato (0%)">Pianificato (0%)</option>
                <option value="Avviato (25%)">Avviato (25%)</option>
                <option value="In corso (50%)">In corso (50%)</option>
                <option value="Rifiniture (75%)">Rifiniture (75%)</option>
                <option value="Completato (100%)">Completato (100%)</option>
            </select>

            <label for="cliente">Cliente</label>
            <input type="text" id="cliente" name="cliente" required>

            <br>
            <button type="submit">Salva cantiere</button>
        </form>
    </div>
</body>
</html>
