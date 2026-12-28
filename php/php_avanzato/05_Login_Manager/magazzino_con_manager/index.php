<?php
/**
 * File: index.php (Magazzino adattato con LoginManager)
 * Punto 6: usa lo stesso identico modulo LoginManager generico.
 */
require_once __DIR__ . '/bootstrap.php';

$erroreLogin = $auth->gestisciRichiesta();
$messaggio = '';

if ($auth->isAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['azione'] ?? '') === 'nuovo_articolo') {
    $_SESSION['mag_articoli'][] = [
        'codice' => trim($_POST['codice'] ?? ''),
        'nome' => trim($_POST['nome'] ?? ''),
        'categoria' => $_POST['categoria'] ?? 'altro',
        'armadio' => (int)($_POST['armadio'] ?? 1),
        'stanza' => (int)($_POST['stanza'] ?? 1),
    ];
    $messaggio = 'Articolo salvato in inventario!';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Magazzino con LoginManager</title>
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
        <strong>Gestione Magazzino (con LoginManager)</strong>
        <?php if ($auth->isLogged()): ?>
            <?= $auth->renderLoginForm('index.php') ?>
        <?php endif; ?>
    </div>

    <?php if (!$auth->isLogged()): ?>
        <h2>Accedi al magazzino</h2>
        <?= $auth->renderLoginForm('index.php', $erroreLogin) ?>
        <p><small>Test: <code>admin / admin123</code> oppure <code>luca / user123</code></small></p>
    <?php else: ?>
        <?php if ($messaggio !== ''): ?><div class="ok"><?= htmlspecialchars($messaggio) ?></div><?php endif; ?>

        <?php if ($auth->isAdmin()): ?>
            <div class="card">
                <h2>Inserimento articolo (Solo Admin)</h2>
                <form method="POST" action="index.php">
                    <input type="hidden" name="azione" value="nuovo_articolo">
                    <input type="text" name="codice" placeholder="Codice" required>
                    <input type="text" name="nome" placeholder="Nome" required>
                    <select name="categoria">
                        <option value="elettronica">elettronica</option>
                        <option value="casalinghi">casalinghi</option>
                        <option value="altro">altro</option>
                    </select>
                    <input type="number" name="armadio" placeholder="Armadio" min="1" required style="width:80px;">
                    <input type="number" name="stanza" placeholder="Stanza" min="1" required style="width:80px;">
                    <button type="submit">Salva</button>
                </form>
            </div>
        <?php else: ?>
            <div class="card"><em>Accesso in sola lettura: puoi visualizzare l'inventario.</em></div>
        <?php endif; ?>

        <div class="card">
            <h2>Inventario</h2>
            <table>
                <thead><tr><th>Codice</th><th>Nome</th><th>Categoria</th><th>Armadio</th><th>Stanza</th></tr></thead>
                <tbody>
                    <?php foreach ($_SESSION['mag_articoli'] as $a): ?>
                        <tr>
                            <td><?= htmlspecialchars($a['codice']) ?></td>
                            <td><?= htmlspecialchars($a['nome']) ?></td>
                            <td><?= htmlspecialchars($a['categoria']) ?></td>
                            <td><?= (int)$a['armadio'] ?></td>
                            <td><?= (int)$a['stanza'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</body>
</html>
