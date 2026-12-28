<?php
/**
 * File: config.php
 * Inizializza la sessione (per memorizzare le liste di cantieri e sopralluoghi)
 * e il LoginCookieManager (per memorizzare il login tramite cookie).
 *
 * Credenziali di prova:
 * - capocantiere / capo123   (ruolo: capocantiere -> può visualizzare e inserire)
 * - operaio      / operaio123 (ruolo: operaio      -> può solo visualizzare le stampe)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/LoginCookieManager.php';

$utentiCantieri = [
    'capocantiere' => [
        'password_hash' => password_hash('capo123', PASSWORD_DEFAULT),
        'ruolo' => 'capocantiere',
    ],
    'operaio' => [
        'password_hash' => password_hash('operaio123', PASSWORD_DEFAULT),
        'ruolo' => 'operaio',
    ],
];

$auth = new LoginCookieManager($utentiCantieri);

// Ulteriore richiesta n. 1: liste memorizzate in $_SESSION come array associativi
// (usare array associativi evita problemi di serializzazione/autoload di oggetti in sessione).
if (!isset($_SESSION['cantieri'])) {
    $_SESSION['cantieri'] = [
        [
            'capoCantiere' => 'Ing. Luca Ferri',
            'indirizzo' => 'Via Roma 18, Bologna',
            'statoAvanzamentoLavori' => 'In corso (45%)',
            'cliente' => 'Immobiliare Sole Srl',
        ],
    ];
}
if (!isset($_SESSION['sopralluoghi'])) {
    $_SESSION['sopralluoghi'] = [
        [
            'nomeCognomeIncaricato' => 'Giulia Moretti',
            'indirizzo' => 'Corso Giovecca 90, Ferrara',
            'nomeCognomeCliente' => 'Paolo Conti',
        ],
    ];
}

/**
 * Ulteriore richiesta n. 4: ogni pagina (tranne login.php) è accessibile solo ai loggati.
 */
function richiediLogin(LoginCookieManager $auth): void
{
    if (!$auth->isLogged()) {
        header('Location: login.php?errore=non_loggato');
        exit;
    }
}

/**
 * Ulteriore richiesta n. 5: differenziazione dei permessi tra capocantiere e operaio.
 */
function richiediCapocantiere(LoginCookieManager $auth): void
{
    richiediLogin($auth);
    if (!$auth->isCapocantiere()) {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="it"><head><meta charset="UTF-8"><title>Accesso negato</title>'
            . '<link rel="stylesheet" href="style.css"></head><body>'
            . '<div class="card"><h2>403 - Accesso negato</h2>'
            . '<p>Il profilo <strong>operaio</strong> è abilitato alla sola visualizzazione delle stampe di cantieri e sopralluoghi.</p>'
            . '<a href="index.php">&larr; Torna alla pagina principale</a></div></body></html>';
        exit;
    }
}
