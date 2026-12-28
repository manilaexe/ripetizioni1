<?php
/**
 * File: index.php
 * Punto 1: chiede all'utente quanti articoli (N) vuole inserire contemporaneamente.
 */
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Magazzino - Numero articoli</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .card { background: #fff; padding: 20px; border-radius: 8px; max-width: 480px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        button { margin-top: 14px; padding: 10px 16px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Gestione Magazzino</h1>
        <form action="form_articoli.php" method="POST">
            <label for="N">Quanti articoli vuoi inserire contemporaneamente?</label>
            <input type="number" id="N" name="N" min="1" max="50" value="2" required>
            <button type="submit">Genera form di inserimento</button>
        </form>
    </div>
</body>
</html>
