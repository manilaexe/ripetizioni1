<?php
/**
 * File: index.php (Ospedale con sessioni)
 * Accessibile a tutti gli utenti loggati (base e admin).
 * - Utente base: prenota visite secondo anagrafica e turni esistenti.
 * - Admin: vede anche il pannello per inserire anagrafiche e gestire i turni.
 */
require_once __DIR__ . '/auth_config.php';
verificaLogin();

$isAdmin = ($_SESSION['ruolo'] === 'admin');
$dati = $_SESSION['anagrafica_ospedale'];
$esitoPrenotazione = '';

// Funzione base: prenotazione visita (consentita a tutti i loggati)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['azione']) && $_POST['azione'] === 'prenota') {
    $indiceMedico = (int)($_POST['medico'] ?? -1);
    $dataVisita = trim($_POST['data_visita'] ?? '');
    if (isset($dati['medici'][$indiceMedico]) && $dataVisita !== '') {
        $med = $dati['medici'][$indiceMedico];
        $_SESSION['anagrafica_ospedale']['prenotazioni'][] = [
            'utente' => $_SESSION['username'],
            'medico' => 'Dott. ' . $med['nome'] . ' ' . $med['cognome'] . ' (' . $med['reparto'] . ')',
            'data' => $dataVisita,
        ];
        $dati = $_SESSION['anagrafica_ospedale'];
        $esitoPrenotazione = 'Visita prenotata con successo!';
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Home - Gestione Ospedale</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .card { background: #fff; padding: 18px; border-radius: 8px; margin-bottom: 18px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 10px; text-align: left; }
        th { background: #1e4b73; color: #fff; }
        .btn { display: inline-block; padding: 8px 14px; background: #1e4b73; color: #fff; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .ok { background: #f0fdf4; color: #166534; padding: 8px; border-left: 4px solid #166534; margin-bottom: 10px; }
    </style>
</head>
<body>
    <?php renderHeader('Gestione Ospedale - Area Riservata'); ?>

    <?php if ($isAdmin): ?>
        <div class="card">
            <h2>Pannello Amministratore (Condizione 3 soddisfatta)</h2>
            <p>Hai accesso alle funzioni avanzate di anagrafica e turni.</p>
            <a class="btn" href="gestione_admin.php">Gestisci Medici, Infermieri, Pazienti e Turni</a>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>Medici e turni disponibili</h2>
        <table>
            <thead><tr><th>Medico</th><th>Reparto</th><th>Turno</th></tr></thead>
            <tbody>
                <?php foreach ($dati['medici'] as $m): ?>
                    <tr>
                        <td>Dott. <?= htmlspecialchars($m['nome'] . ' ' . $m['cognome']) ?></td>
                        <td><?= htmlspecialchars($m['reparto']) ?></td>
                        <td><?= htmlspecialchars($m['turno']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Prenota una visita (Funzione base)</h2>
        <?php if ($esitoPrenotazione !== ''): ?>
            <div class="ok"><?= htmlspecialchars($esitoPrenotazione) ?></div>
        <?php endif; ?>
        <form action="index.php" method="POST">
            <input type="hidden" name="azione" value="prenota">
            <label>Medico:</label>
            <select name="medico" required style="padding:6px;">
                <?php foreach ($dati['medici'] as $idx => $m): ?>
                    <option value="<?= $idx ?>">Dott. <?= htmlspecialchars($m['nome'] . ' ' . $m['cognome'] . ' - ' . $m['reparto'] . ' (' . $m['turno'] . ')') ?></option>
                <?php endforeach; ?>
            </select>
            <label style="margin-left:12px;">Data:</label>
            <input type="date" name="data_visita" required style="padding:5px;">
            <button type="submit" class="btn" style="margin-left:12px;">Prenota</button>
        </form>

        <?php if (!empty($dati['prenotazioni'])): ?>
            <h3 style="margin-top:16px;">Prenotazioni registrate</h3>
            <ul>
                <?php foreach ($dati['prenotazioni'] as $p): ?>
                    <li><?= htmlspecialchars($p['data'] . ' - ' . $p['medico'] . ' (prenotato da ' . $p['utente'] . ')') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</body>
</html>
