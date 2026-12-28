<?php
/**
 * File: riepilogo.php (Magazzino con sessioni)
 * Protetto da verificaAdmin(): aggiunge gli articoli all'inventario in sessione.
 */
require_once __DIR__ . '/auth_config.php';
verificaAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['N'])) {
    header('Location: index.php');
    exit;
}

$N = max(1, min(20, (int)$_POST['N']));
$categorieAmmesse = ['elettronica', 'casalinghi', 'altro'];
for ($i = 1; $i <= $N; $i++) {
    $cat = $_POST['categoria' . $i] ?? 'altro';
    if (!in_array($cat, $categorieAmmesse, true)) {
        $cat = 'altro';
    }
    $_SESSION['inventario'][] = [
        'codice' => trim($_POST['codice' . $i] ?? ''),
        'nome' => trim($_POST['nome' . $i] ?? ''),
        'categoria' => $cat,
        'numeroArmadio' => (int)($_POST['numeroArmadio' . $i] ?? 0),
        'numeroStanza' => (int)($_POST['numeroStanza' . $i] ?? 0),
    ];
}

header('Location: index.php');
exit;
