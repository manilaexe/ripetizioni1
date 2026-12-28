<?php
/**
 * File: gestione_admin.php (Ospedale con sessioni)
 * Funzione avanzata protetta sia da verificaLogin() sia da verificaAdmin().
 */
require_once __DIR__ . '/auth_config.php';
verificaAdmin();

$esito = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $nome = trim($_POST['nome'] ?? '');
    $cognome = trim($_POST['cognome'] ?? '');
    $reparto = trim($_POST['reparto'] ?? '');
    $turno = trim($_POST['turno'] ?? 'Mattina');

    if ($nome !== '' && $cognome !== '') {
        if ($tipo === 'medico') {
            $_SESSION['anagrafica_ospedale']['medici'][] = [
                'nome' => $nome, 'cognome' => $cognome, 'reparto' => $reparto, 'turno' => $turno
            ];
            $esito = 'Nuovo medico inserito!';
        } elseif ($tipo === 'infermiere') {
            $_SESSION['anagrafica_ospedale']['infermieri'][] = [
                'nome' => $nome, 'cognome' => $cognome, 'reparto' => $reparto, 'turno' => $turno
            ];
            $esito = 'Nuovo infermiere inserito!';
        } elseif ($tipo === 'paziente') {
            $_SESSION['anagrafica_ospedale']['pazienti'][] = [
                'nome' => $nome, 'cognome' => $cognome, 'diagnosi' => $reparto
            ];
            $esito = 'Nuovo paziente inserito!';
        }
    }
}
$dati = $_SESSION['anagrafica_ospedale'];
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Admin - Ospedale</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .card { background: #fff; padding: 18px; border-radius: 8px; margin-bottom: 18px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        input, select { padding: 7px; margin: 4px 8px 8px 0; }
        button { padding: 8px 14px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .ok { background: #f0fdf4; color: #166534; padding: 8px; border-left: 4px solid #166534; margin-bottom: 10px; }
    </style>
</head>
<body>
    <?php renderHeader('Gestione Anagrafica e Turni (Solo Admin)'); ?>
    <p><a href="index.php">&larr; Torna alla home</a></p>

    <div class="card">
        <h2>Inserisci nuovo record anagrafico / turno</h2>
        <?php if ($esito !== ''): ?>
            <div class="ok"><?= htmlspecialchars($esito) ?></div>
        <?php endif; ?>
        <form action="gestione_admin.php" method="POST">
            <select name="tipo">
                <option value="medico">Medico</option>
                <option value="infermiere">Infermiere</option>
                <option value="paziente">Paziente</option>
            </select>
            <input type="text" name="nome" placeholder="Nome" required>
            <input type="text" name="cognome" placeholder="Cognome" required>
            <input type="text" name="reparto" placeholder="Reparto o Diagnosi (paziente)" required>
            <select name="turno">
                <option value="Mattina">Mattina</option>
                <option value="Pomeriggio">Pomeriggio</option>
                <option value="Notte">Notte</option>
            </select>
            <button type="submit">Salva</button>
        </form>
    </div>

    <div class="card">
        <h3>Riepilogo attuale</h3>
        <p><strong>Medici:</strong> <?= count($dati['medici']) ?> | <strong>Infermieri:</strong> <?= count($dati['infermieri']) ?> | <strong>Pazienti:</strong> <?= count($dati['pazienti']) ?></p>
    </div>
</body>
</html>
