<?php
/**
 * File: logout.php (Magazzino con sessioni)
 * Svuota $_SESSION, elimina il cookie di sessione e distrugge la sessione sul server.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();
header('Location: login.php?logout=1');
exit;
