<?php
/**
 * File: login.php (Magazzino con sessioni)
 */
require_once __DIR__ . '/auth_config.php';

if (!empty($_SESSION['logged']) && $_SESSION['logged'] === true) {
    header('Location: index.php');
    exit;
}

$errore = '';
$messaggio = '';
if (isset($_GET['errore']) && $_GET['errore'] === 'non_loggato') {
    $errore = 'Sessione non attiva: effettua il login per accedere al magazzino.';
}
if (isset($_GET['logout'])) {
    $messaggio = 'Logout eseguito con successo.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $utenti = getUtentiMagazzino();

    if ($username === '' || $password === '') {
        $errore = 'Compila tutti i campi.';
    } elseif (isset($utenti[$username]) && password_verify($password, $utenti[$username]['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['logged'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['ruolo'] = $utenti[$username]['ruolo'];
        header('Location: index.php');
        exit;
    } else {
        $errore = 'Credenziali non valide.';
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login - Magazzino</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .box { background: #fff; padding: 24px; border-radius: 8px; max-width: 380px; margin: 40px auto; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { width: 100%; margin-top: 16px; padding: 10px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .errore { background: #fef2f2; color: #991b1b; padding: 10px; border-left: 4px solid #991b1b; margin-bottom: 12px; }
        .ok { background: #f0fdf4; color: #166534; padding: 10px; border-left: 4px solid #166534; margin-bottom: 12px; }
        .hint { font-size: 0.85em; color: #475569; margin-top: 14px; background: #f1f5f9; padding: 10px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Login Magazzino</h1>
        <?php if ($errore !== ''): ?><div class="errore"><?= htmlspecialchars($errore) ?></div><?php endif; ?>
        <?php if ($messaggio !== ''): ?><div class="ok"><?= htmlspecialchars($messaggio) ?></div><?php endif; ?>
        <form action="login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Accedi</button>
        </form>
        <div class="hint">
            Admin: <code>admin</code> / <code>admin123</code><br>
            Utente base: <code>luca</code> / <code>user123</code>
        </div>
    </div>
</body>
</html>
