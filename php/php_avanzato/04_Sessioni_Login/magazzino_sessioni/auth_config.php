<?php
/**
 * File: auth_config.php (Magazzino con sessioni)
 * Utenti di prova:
 * - admin / admin123  (ruolo: admin -> visualizza e inserisce prodotti)
 * - luca  / user123   (ruolo: user  -> sola visualizzazione inventario)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getUtentiMagazzino(): array
{
    static $utenti = null;
    if ($utenti === null) {
        $utenti = [
            'admin' => [
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'ruolo' => 'admin',
            ],
            'luca' => [
                'password_hash' => password_hash('user123', PASSWORD_DEFAULT),
                'ruolo' => 'user',
            ],
        ];
    }
    return $utenti;
}

function verificaLogin(): void
{
    if (
        session_status() !== PHP_SESSION_ACTIVE ||
        !isset($_SESSION['logged']) ||
        $_SESSION['logged'] !== true
    ) {
        header('Location: login.php?errore=non_loggato');
        exit;
    }
}

function verificaAdmin(): void
{
    verificaLogin();
    if (!isset($_SESSION['ruolo']) || $_SESSION['ruolo'] !== 'admin') {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="it"><head><meta charset="UTF-8"><title>Accesso negato</title></head><body style="font-family:Arial;margin:24px;">';
        echo '<h2>403 - Accesso negato</h2><p>Solo un amministratore può inserire nuovi prodotti nel magazzino.</p>';
        echo '<a href="index.php">&larr; Torna all\'inventario</a></body></html>';
        exit;
    }
}

function renderHeader(string $titolo): void
{
    echo '<div style="display:flex;justify-content:space-between;align-items:center;background:#1e4b73;color:#fff;padding:12px 20px;border-radius:8px;margin-bottom:20px;">';
    echo '<div><strong>' . htmlspecialchars($titolo) . '</strong>';
    if (!empty($_SESSION['logged'])) {
        echo ' &nbsp;|&nbsp; <small>Utente: ' . htmlspecialchars($_SESSION['username'] ?? '') . ' (' . htmlspecialchars($_SESSION['ruolo'] ?? '') . ')</small>';
    }
    echo '</div>';
    if (!empty($_SESSION['logged'])) {
        echo '<form action="logout.php" method="POST" style="margin:0;">'
            . '<button type="submit" style="background:#dc2626;color:#fff;border:none;padding:7px 14px;border-radius:4px;cursor:pointer;">Logout</button>'
            . '</form>';
    }
    echo '</div>';
}

// Inventario iniziale persistito nella sessione
if (!isset($_SESSION['inventario'])) {
    $_SESSION['inventario'] = [
        ['codice' => 'EL-001', 'nome' => 'Tastiera meccanica', 'categoria' => 'elettronica', 'numeroArmadio' => 1, 'numeroStanza' => 2],
        ['codice' => 'CS-014', 'nome' => 'Set bicchieri', 'categoria' => 'casalinghi', 'numeroArmadio' => 3, 'numeroStanza' => 1],
    ];
}
