<?php
/**
 * File: auth_config.php (Ospedale con sessioni)
 * Contiene le credenziali fittizie cifrate con password_hash() e
 * helper condivisi per verificare sessione, login e ruolo admin.
 *
 * Utenti di prova:
 * - admin / admin123  (ruolo: admin)
 * - mario / user123   (ruolo: user)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Array utenti simulato (in produzione risiede in un database).
// Le password sono hashate con password_hash(..., PASSWORD_DEFAULT) così non sono in chiaro.
function getUtentiOspedale(): array
{
    static $utenti = null;
    if ($utenti === null) {
        $utenti = [
            'admin' => [
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'ruolo' => 'admin',
                'nome_visualizzato' => 'Amministratore Ospedale',
            ],
            'mario' => [
                'password_hash' => password_hash('user123', PASSWORD_DEFAULT),
                'ruolo' => 'user',
                'nome_visualizzato' => 'Mario Rossi (Paziente)',
            ],
        ];
    }
    return $utenti;
}

/**
 * Verifica Condizione 1 (sessione attiva) e Condizione 2 (logged === true).
 */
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

/**
 * Verifica Condizione 3: l'utente loggato deve essere anche di tipo "admin".
 */
function verificaAdmin(): void
{
    verificaLogin();
    if (!isset($_SESSION['ruolo']) || $_SESSION['ruolo'] !== 'admin') {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="it"><head><meta charset="UTF-8"><title>Accesso negato</title></head><body style="font-family:Arial;margin:24px;">';
        echo '<h2>403 - Accesso negato</h2><p>Questa funzione avanzata è riservata agli utenti amministratori.</p>';
        echo '<a href="index.php">&larr; Torna alla home</a></body></html>';
        exit;
    }
}

/**
 * Renderizza la barra superiore con il pulsante Logout in alto a destra
 * quando esiste un login attivo.
 */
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

// Dati di esempio condivisi in sessione per rendere interattive prenotazioni e inserimenti
if (!isset($_SESSION['anagrafica_ospedale'])) {
    $_SESSION['anagrafica_ospedale'] = [
        'medici' => [
            ['nome' => 'Franco', 'cognome' => 'Franchi', 'reparto' => 'Chirurgia', 'turno' => 'Mattina'],
            ['nome' => 'Elena', 'cognome' => 'Verdi', 'reparto' => 'Cardiologia', 'turno' => 'Pomeriggio'],
        ],
        'infermieri' => [
            ['nome' => 'Dipti', 'cognome' => 'Gutierrez', 'reparto' => 'Pronto Soccorso', 'turno' => 'Mattina'],
        ],
        'pazienti' => [
            ['nome' => 'Mattia', 'cognome' => 'Falcone', 'diagnosi' => 'Controllo setto nasale'],
        ],
        'prenotazioni' => [],
    ];
}
