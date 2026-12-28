<?php
/**
 * File: crea_sopralluogo.php
 * Accessibile solo agli utenti loggati con ruolo "capocantiere".
 * Salva il nuovo sopralluogo in $_SESSION['sopralluoghi'].
 */
require_once __DIR__ . '/config.php';
richiediCapocantiere($auth);

$errore = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $incaricato = trim($_POST['nomeCognomeIncaricato'] ?? '');
    $indirizzo = trim($_POST['indirizzo'] ?? '');
    $cliente = trim($_POST['nomeCognomeCliente'] ?? '');

    if ($incaricato === '' || $indirizzo === '' || $cliente === '') {
        $errore = 'Compila tutti i campi obbligatori del sopralluogo.';
    } else {
        $_SESSION['sopralluoghi'][] = [
            'nomeCognomeIncaricato' => $incaricato,
            'indirizzo' => $indirizzo,
            'nomeCognomeCliente' => $cliente,
        ];
        header('Location: index.php?salvato=sopralluogo');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Crea Sopralluogo - 5Ain costruzioni fantastiche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <strong>Nuovo Sopralluogo</strong>
        <div>
            <a href="index.php">Home</a>
            <a href="crea_cantiere.php">crea cantiere</a>
            <a href="logout.php" class="logout">LOGOUT</a>
        </div>
    </div>

    <div class="card">
        <h2>Inserisci un nuovo sopralluogo</h2>
        <?php if ($errore !== ''): ?><div class="errore"><?= htmlspecialchars($errore) ?></div><?php endif; ?>

        <form action="crea_sopralluogo.php" method="POST">
            <label for="incaricato">Nome e cognome incaricato</label>
            <input type="text" id="incaricato" name="nomeCognomeIncaricato" required>

            <label for="indirizzo">Indirizzo</label>
            <input type="text" id="indirizzo" name="indirizzo" required>

            <label for="cliente">Nome e cognome cliente</label>
            <input type="text" id="cliente" name="nomeCognomeCliente" required>

            <br>
            <button type="submit">Salva sopralluogo</button>
        </form>
    </div>
</body>
</html>
