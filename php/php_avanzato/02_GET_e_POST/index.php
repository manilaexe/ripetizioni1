<?php
/**
 * File: index.php
 * Contiene due form identiche nei campi (Nome, Cognome, Codice fiscale)
 * che inviano i dati a "cognomestudente.php" rispettivamente con metodo GET e POST.
 * Nota: rinominare "cognomestudente.php" con il proprio cognome prima della consegna!
 */
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Esercitazione GET e POST</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .grid { display: flex; gap: 24px; flex-wrap: wrap; }
        form { background: #fff; padding: 20px; border-radius: 8px; width: 320px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"] { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 14px; padding: 10px 16px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .note { background: #eef4fa; border-left: 4px solid #1e4b73; padding: 14px; margin-top: 24px; max-width: 684px; }
    </style>
</head>
<body>
    <h1>Invio dati con GET e POST</h1>

    <div class="grid">
        <!-- FORM 1: Invio tramite metodo GET -->
        <form action="cognomestudente.php" method="GET">
            <h2>Metodo GET</h2>
            <label for="get_nome">Nome:</label>
            <input type="text" id="get_nome" name="nome" required>

            <label for="get_cognome">Cognome:</label>
            <input type="text" id="get_cognome" name="cognome" required>

            <label for="get_cf">Codice fiscale:</label>
            <input type="text" id="get_cf" name="codice_fiscale" placeholder="Es. RSSMRA80A01H501U" required>

            <button type="submit">Invia con GET</button>
        </form>

        <!-- FORM 2: Invio tramite metodo POST -->
        <form action="cognomestudente.php" method="POST">
            <h2>Metodo POST</h2>
            <label for="post_nome">Nome:</label>
            <input type="text" id="post_nome" name="nome" required>

            <label for="post_cognome">Cognome:</label>
            <input type="text" id="post_cognome" name="cognome" required>

            <label for="post_cf">Codice fiscale:</label>
            <input type="text" id="post_cf" name="codice_fiscale" placeholder="Es. RSSMRA80A01H501U" required>

            <button type="submit">Invia con POST</button>
        </form>
    </div>

    <div class="note">
        <strong>Osserva la barra degli indirizzi dopo l'invio!</strong>
        Con <strong>GET</strong> vedrai tutti i parametri nell'URL (es. <code>?nome=Mario&amp;cognome=Rossi&amp;codice_fiscale=...</code>).
        Con <strong>POST</strong> i dati viaggiano nel corpo della richiesta HTTP e l'URL rimane pulito.
    </div>
</body>
</html>
