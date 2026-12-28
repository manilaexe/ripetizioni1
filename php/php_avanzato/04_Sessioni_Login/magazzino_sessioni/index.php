<?php
/**
 * File: index.php (Magazzino con sessioni)
 * Tutti gli utenti loggati vedono l'inventario.
 * Solo gli utenti admin vedono la form per inserire nuovi articoli (form dinamica).
 */
require_once __DIR__ . '/auth_config.php';
verificaLogin();
$isAdmin = ($_SESSION['ruolo'] === 'admin');
$inventario = $_SESSION['inventario'];
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Inventario Magazzino</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .card { background: #fff; padding: 18px; border-radius: 8px; margin-bottom: 18px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background: #1e4b73; color: #fff; }
        button { padding: 8px 14px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <?php renderHeader('Gestione Magazzino'); ?>

    <?php if ($isAdmin): ?>
        <div class="card">
            <h2>Inserisci nuovi articoli (Solo Admin)</h2>
            <form action="inserisci_articoli.php" method="POST">
                <label for="N">Numero di articoli da inserire:</label>
                <input type="number" id="N" name="N" min="1" max="20" value="2" required style="width:80px;padding:6px;margin:0 10px;">
                <button type="submit">Crea form dinamica</button>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <em>Modalità sola lettura: puoi visualizzare l'inventario ma non inserire nuovi prodotti.</em>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>Inventario attuale (<?= count($inventario) ?> articoli)</h2>
        <table>
            <thead>
                <tr><th>Codice</th><th>Nome</th><th>Categoria</th><th>Armadio</th><th>Stanza</th></tr>
            </thead>
            <tbody>
                <?php foreach ($inventario as $art): ?>
                    <tr>
                        <td><?= htmlspecialchars($art['codice']) ?></td>
                        <td><?= htmlspecialchars($art['nome']) ?></td>
                        <td><?= htmlspecialchars($art['categoria']) ?></td>
                        <td><?= (int)$art['numeroArmadio'] ?></td>
                        <td><?= (int)$art['numeroStanza'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
