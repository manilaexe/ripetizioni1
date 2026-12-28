<?php
/**
 * File: bootstrap.php (Magazzino con LoginManager)
 * Riutilizza esattamente lo stesso file LoginManager.php dell'ospedale!
 */
require_once __DIR__ . '/LoginManager.php';

$utentiMagazzino = [
    'admin' => ['password_hash' => password_hash('admin123', PASSWORD_DEFAULT), 'ruolo' => 'admin'],
    'luca' => ['password_hash' => password_hash('user123', PASSWORD_DEFAULT), 'ruolo' => 'user'],
];

$auth = new LoginManager($utentiMagazzino, 'magazzino_auth');

if (!isset($_SESSION['mag_articoli'])) {
    $_SESSION['mag_articoli'] = [
        ['codice' => 'EL-100', 'nome' => 'Mouse wireless', 'categoria' => 'elettronica', 'armadio' => 2, 'stanza' => 1],
    ];
}
