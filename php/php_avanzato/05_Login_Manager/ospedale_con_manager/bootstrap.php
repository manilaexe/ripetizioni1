<?php
/**
 * File: bootstrap.php (Ospedale con LoginManager)
 * Istanzia una sola volta il modulo generico LoginManager con gli utenti dell'ospedale.
 */
require_once __DIR__ . '/LoginManager.php';

$utentiOspedale = [
    'admin' => ['password_hash' => password_hash('admin123', PASSWORD_DEFAULT), 'ruolo' => 'admin'],
    'mario' => ['password_hash' => password_hash('user123', PASSWORD_DEFAULT), 'ruolo' => 'user'],
];

$auth = new LoginManager($utentiOspedale, 'ospedale_auth');

if (!isset($_SESSION['osp_medici'])) {
    $_SESSION['osp_medici'] = [
        ['nome' => 'Franco Franchi', 'reparto' => 'Chirurgia', 'turno' => 'Mattina'],
        ['nome' => 'Elena Verdi', 'reparto' => 'Cardiologia', 'turno' => 'Pomeriggio'],
    ];
}
if (!isset($_SESSION['osp_prenotazioni'])) {
    $_SESSION['osp_prenotazioni'] = [];
}
