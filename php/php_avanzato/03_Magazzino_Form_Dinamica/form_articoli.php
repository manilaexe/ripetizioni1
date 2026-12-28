<?php
/**
 * File: form_articoli.php
 * Punto 2: riceve il parametro POST "N" e genera dinamicamente la form per N articoli.
 * Punto 4: include la <select> per scegliere la categoria (elettronica, casalinghi, altro).
 * Punto 5: include la scelta del formato di output (HTML o JSON).
 */
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['N'])) {
    header('Location: index.php');
    exit;
}

// Convertiamo in intero e controlliamo che sia compreso in un intervallo valido
$N = (int)$_POST['N'];
if ($N < 1) {
    $N = 1;
} elseif ($N > 50) {
    $N = 50; // Limite prudenziale per evitare form enormi
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Inserimento di <?= $N ?> articoli</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .articolo { background: #fff; padding: 16px; border-radius: 8px; margin-bottom: 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        .row { display: flex; flex-wrap: wrap; gap: 12px; }
        .field { flex: 1 1 180px; }
        label { display: block; font-size: 0.9em; font-weight: bold; margin-bottom: 4px; }
        input, select { width: 100%; padding: 7px; box-sizing: border-box; }
        .footer-box { background: #eef4fa; padding: 14px; border-radius: 8px; margin-top: 14px; }
        button { margin-top: 12px; padding: 10px 18px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Inserimento dati per <?= $N ?> articoli</h1>

    <form action="riepilogo.php" method="POST">
        <?php for ($i = 1; $i <= $N; $i++): ?>
            <div class="articolo">
                <h3>Articolo <?= $i ?></h3>
                <div class="row">
                    <div class="field">
                        <label for="nome<?= $i ?>">Nome:</label>
                        <!-- Usiamo attributi name dinamici: nome1, nome2, ... -->
                        <input type="text" id="nome<?= $i ?>" name="nome<?= $i ?>" required>
                    </div>
                    <div class="field">
                        <label for="codice<?= $i ?>">Codice:</label>
                        <input type="text" id="codice<?= $i ?>" name="codice<?= $i ?>" required>
                    </div>
                    <div class="field">
                        <label for="armadio<?= $i ?>">Numero Armadio:</label>
                        <input type="number" id="armadio<?= $i ?>" name="numeroArmadio<?= $i ?>" min="1" required>
                    </div>
                    <div class="field">
                        <label for="stanza<?= $i ?>">Numero Stanza:</label>
                        <input type="number" id="stanza<?= $i ?>" name="numeroStanza<?= $i ?>" min="1" required>
                    </div>
                    <div class="field">
                        <!-- Punto 4: Menu a tendina per la categoria -->
                        <label for="categoria<?= $i ?>">Categoria:</label>
                        <select id="categoria<?= $i ?>" name="categoria<?= $i ?>" required>
                            <option value="elettronica">elettronica</option>
                            <option value="casalinghi">casalinghi</option>
                            <option value="altro">altro</option>
                        </select>
                    </div>
                </div>
            </div>
        <?php endfor; ?>

        <!-- Campo nascosto necessario per sapere nella pagina successiva quanti cicli fare -->
        <input type="hidden" name="N" value="<?= $N ?>">

        <!-- Punto 5: Scelta del formato di output (HTML o JSON) -->
        <div class="footer-box">
            <label for="formato">Formato di output desiderato:</label>
            <select id="formato" name="formato" style="max-width: 240px;">
                <option value="HTML">HTML (tabella riepilogativa)</option>
                <option value="JSON">JSON (risposta strutturata)</option>
            </select>
            <br>
            <button type="submit">Invia articoli</button>
        </div>
    </form>
    <p><a href="index.php">&larr; Cambia numero di articoli</a></p>
</body>
</html>
