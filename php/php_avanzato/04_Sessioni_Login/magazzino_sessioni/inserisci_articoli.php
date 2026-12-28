<?php
/**
 * File: inserisci_articoli.php (Magazzino con sessioni)
 * Protetto da verificaAdmin(): un utente normale non può accedere nemmeno digitando l'URL.
 */
require_once __DIR__ . '/auth_config.php';
verificaAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['N'])) {
    header('Location: index.php');
    exit;
}
$N = max(1, min(20, (int)$_POST['N']));
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Inserimento articoli (Admin)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .card { background: #fff; padding: 16px; border-radius: 8px; margin-bottom: 12px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        input, select { padding: 6px; margin: 4px 8px 4px 0; }
        button { padding: 10px 16px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <?php renderHeader('Inserimento dinamico articoli (Solo Admin)'); ?>
    <p><a href="index.php">&larr; Torna all'inventario</a></p>
    <form action="riepilogo.php" method="POST">
        <?php for ($i = 1; $i <= $N; $i++): ?>
            <div class="card">
                <strong>Articolo <?= $i ?>:</strong><br>
                <input type="text" name="nome<?= $i ?>" placeholder="Nome" required>
                <input type="text" name="codice<?= $i ?>" placeholder="Codice" required>
                <input type="number" name="numeroArmadio<?= $i ?>" placeholder="Armadio" min="1" required>
                <input type="number" name="numeroStanza<?= $i ?>" placeholder="Stanza" min="1" required>
                <select name="categoria<?= $i ?>">
                    <option value="elettronica">elettronica</option>
                    <option value="casalinghi">casalinghi</option>
                    <option value="altro">altro</option>
                </select>
            </div>
        <?php endfor; ?>
        <input type="hidden" name="N" value="<?= $N ?>">
        <button type="submit">Salva nell'inventario</button>
    </form>
</body>
</html>
