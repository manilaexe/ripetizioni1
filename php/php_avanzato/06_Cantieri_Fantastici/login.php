<?php
/**
 * File: login.php
 * Unica pagina accessibile anche senza cookie di login attivo.
 */
require_once __DIR__ . '/config.php';

if ($auth->isLogged()) {
    header('Location: index.php');
    exit;
}

$errore = '';
$messaggio = '';
if (isset($_GET['errore']) && $_GET['errore'] === 'non_loggato') {
    $errore = 'Accesso negato: devi effettuare il login per visualizzare questa pagina.';
}
if (isset($_GET['logout'])) {
    $messaggio = 'Logout effettuato: il cookie di autenticazione è stato eliminato.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($auth->login($username, $password)) {
        header('Location: index.php');
        exit;
    }
    $errore = 'Credenziali errate. Riprova.';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login - 5Ain costruzioni fantastiche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card" style="max-width: 420px; margin: 40px auto;">
        <h1>5Ain costruzioni fantastiche</h1>
        <p>Accesso dipendenti ufficio commerciale e cantiere</p>

        <?php if ($errore !== ''): ?><div class="errore"><?= htmlspecialchars($errore) ?></div><?php endif; ?>
        <?php if ($messaggio !== ''): ?><div class="ok"><?= htmlspecialchars($messaggio) ?></div><?php endif; ?>

        <form action="login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Accedi</button>
        </form>

        <p style="margin-top: 16px; font-size: 0.9em; color: #475569;">
            <strong>Account dimostrativi:</strong><br>
            Capocantiere: <code>capocantiere</code> / <code>capo123</code><br>
            Operaio: <code>operaio</code> / <code>operaio123</code>
        </p>
    </div>
</body>
</html>
