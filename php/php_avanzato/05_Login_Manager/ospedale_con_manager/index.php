<?php
/**
 * File: index.php (Ospedale adattato con LoginManager)
 * Punto 5: utilizza renderLoginForm(), gestisciRichiesta(), isLogged(), isAdmin().
 */
require_once __DIR__ . '/bootstrap.php';

$erroreLogin = $auth->gestisciRichiesta();
$messaggio = '';

// Azione prenotazione visita (utente loggato)
if ($auth->isLogged() && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['azione'] ?? '') === 'prenota') {
    $medico = trim($_POST['medico'] ?? '');
    $data = trim($_POST['data'] ?? '');
    if ($medico !== '' && $data !== '') {
        $_SESSION['osp_prenotazioni'][] = "$data - $medico (utente: " . $auth->getUsername() . ")";
        $messaggio = 'Visita prenotata!';
    }
}

// Azione inserimento medico/turno (solo admin)
if ($auth->isAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['azione'] ?? '') === 'nuovo_medico') {
    $nome = trim($_POST['nome'] ?? '');
    $reparto = trim($_POST['reparto'] ?? '');
    $turno = trim($_POST['turno'] ?? '');
    if ($nome !== '' && $reparto !== '') {
        $_SESSION['osp_medici'][] = ['nome' => $nome, 'reparto' => $reparto, 'turno' => $turno];
        $messaggio = 'Nuovo medico aggiunto!';
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ospedale con LoginManager</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .topbar { display: flex; justify-content: space-between; align-items: center; background: #1e4b73; color: #fff; padding: 12px 18px; border-radius: 8px; margin-bottom: 18px; }
        .card { background: #fff; padding: 18px; border-radius: 8px; margin-bottom: 16px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #1e4b73; color: #fff; }
        .ok { background: #f0fdf4; color: #166534; padding: 8px; border-left: 4px solid #166534; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="topbar">
        <strong>Gestione Ospedale (con LoginManager)</strong>
        <?php if ($auth->isLogged()): ?>
            <?= $auth->renderLoginForm('index.php') ?>
        <?php endif; ?>
    </div>

    <?php if (!$auth->isLogged()): ?>
        <h2>Accedi per continuare</h2>
        <?= $auth->renderLoginForm('index.php', $erroreLogin) ?>
        <p><small>Test: <code>admin / admin123</code> oppure <code>mario / user123</code></small></p>
    <?php else: ?>
        <?php if ($messaggio !== ''): ?><div class="ok"><?= htmlspecialchars($messaggio) ?></div><?php endif; ?>

        <div class="card">
            <h2>Anagrafica Medici e Turni</h2>
            <table>
                <thead><tr><th>Nome</th><th>Reparto</th><th>Turno</th></tr></thead>
                <tbody>
                    <?php foreach ($_SESSION['osp_medici'] as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['nome']) ?></td>
                            <td><?= htmlspecialchars($m['reparto']) ?></td>
                            <td><?= htmlspecialchars($m['turno']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Prenota una visita</h2>
            <form method="POST" action="index.php">
                <input type="hidden" name="azione" value="prenota">
                <select name="medico">
                    <?php foreach ($_SESSION['osp_medici'] as $m): ?>
                        <option><?= htmlspecialchars($m['nome'] . ' - ' . $m['reparto']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="date" name="data" required>
                <button type="submit">Prenota</button>
            </form>
            <?php if (!empty($_SESSION['osp_prenotazioni'])): ?>
                <ul><?php foreach ($_SESSION['osp_prenotazioni'] as $p): ?><li><?= htmlspecialchars($p) ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
        </div>

        <?php if ($auth->isAdmin()): ?>
            <div class="card">
                <h2>Aggiungi medico / turno (Solo Admin)</h2>
                <form method="POST" action="index.php">
                    <input type="hidden" name="azione" value="nuovo_medico">
                    <input type="text" name="nome" placeholder="Nome e Cognome" required>
                    <input type="text" name="reparto" placeholder="Reparto" required>
                    <select name="turno"><option>Mattina</option><option>Pomeriggio</option><option>Notte</option></select>
                    <button type="submit">Aggiungi</button>
                </form>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
