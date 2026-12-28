# Esercizio 2 — Soluzione commentata (GET e POST)

[← Torna al README](../README.md) · [Consegna originale](./CONSEGNA.md)

## 1. Panoramica della soluzione

Per confrontare direttamente `GET` e `POST` nella stessa pagina, [index.php](./index.php) espone due form affiancate identiche (`nome`, `cognome`, `codice_fiscale`) che puntano entrambe a [cognomestudente.php](./cognomestudente.php).

| Caratteristica | `GET` | `POST` |
| :--- | :--- | :--- |
| Dove viaggiano i dati | Nell'URL (query string `?nome=...&cognome=...`) | Nel corpo (body) della richiesta HTTP |
| Visibilità e log | Visibili in barra indirizzi, cronologia e log | Non compaiono nell'URL |
| Lunghezza massima | Limitata (~2000 caratteri pratici) | Molto più ampia; supporta upload file |
| Preferiti / condivisione | Sì: l'URL include i parametri | No: ricaricando chiede reinvio dati |
| Casi d'uso tipici | Ricerche, filtri, paginazione, sola lettura | Login, dati personali, inserimenti/modifiche DB |

> [!WARNING]
> **Prima della consegna:** rinomina `cognomestudente.php` con il tuo cognome reale (es. `rossi.php`) e aggiorna l'attributo `action` in entrambe le form di `index.php`.

## 2. Codice sorgente commentato

### [index.php](./index.php)

```php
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
```

### [cognomestudente.php](./cognomestudente.php)

```php
<?php
/**
 * File: cognomestudente.php (rinominare con il proprio cognome prima della consegna!)
 * Riceve Nome, Cognome e Codice fiscale sia tramite GET sia tramite POST,
 * verifica che il codice fiscale abbia esattamente 16 caratteri e stampa il paragrafo.
 *
 * DIFFERENZE PRINCIPALI E CASI D'USO TRA GET E POST:
 *
 * 1. Visibilità dei dati:
 *    - GET aggiunge i parametri direttamente nell'URL (query string: ?nome=...&cognome=...).
 *      Restano visibili nella barra del browser, nella cronologia e nei log del server.
 *    - POST inserisce i parametri nel corpo (body) della richiesta HTTP: non compaiono nell'URL.
 *
 * 2. Sicurezza / dati sensibili:
 *    - Non usare MAI GET per password, codici fiscali riservati o dati sensibili.
 *    - POST non è cifrato da solo (serve comunque HTTPS), ma evita l'esposizione nell'URL.
 *
 * 3. Dimensione e tipo di dati:
 *    - GET ha un limite di lunghezza legato all'URL (in pratica ~2000 caratteri) e supporta solo testo.
 *    - POST permette di inviare quantità maggiori di dati e file binari (upload).
 *
 * 4. Caching, preferiti e ripetizione richiesta:
 *    - GET è pensato per operazioni di lettura (ricerche, filtri, paginazione): la pagina risultante
 *      può essere salvata nei preferiti o condivisa tramite link.
 *    - POST è pensato per operazioni che modificano lo stato sul server (login, registrazioni,
 *      inserimento/modifica dati nel database, acquisti).
 */

// Rileviamo quale metodo HTTP è stato usato per arrivare a questa pagina
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// In base al metodo selezioniamo l'array superglobale corretto
if ($metodo === 'POST') {
    $sorgente = $_POST;
} elseif ($metodo === 'GET') {
    $sorgente = $_GET;
} else {
    $sorgente = [];
}

// Recuperiamo e puliamo gli spazi iniziali/finali con trim()
$nome = trim($sorgente['nome'] ?? '');
$cognome = trim($sorgente['cognome'] ?? '');
$codiceFiscale = strtoupper(trim($sorgente['codice_fiscale'] ?? ''));

// Verifica che tutti i campi siano presenti
$datiMancanti = ($nome === '' || $cognome === '' || $codiceFiscale === '');

// Controllo sulla lunghezza del codice fiscale (deve essere esattamente 16 caratteri).
// Nota: usiamo mb_strlen() con UTF-8 o strlen() su caratteri ASCII; qui controlliamo !== 16.
$cfValido = (strlen($codiceFiscale) === 16);

// Prepariamo il messaggio richiesto dalla consegna (escaping con htmlspecialchars!)
if ($datiMancanti) {
    $messaggio = 'Attenzione: non hai compilato tutti i campi richiesti. Torna alla form e riprova.';
    $classeCss = 'errore';
} elseif (!$cfValido) {
    $messaggio = 'Ciao sono ' . htmlspecialchars($nome . ' ' . $cognome) . ' ed il mio codice fiscale è errato.';
    $classeCss = 'errore';
} else {
    $messaggio = 'Ciao sono ' . htmlspecialchars($nome . ' ' . $cognome)
        . ' ed il mio codice fiscale è ' . htmlspecialchars($codiceFiscale) . '.';
    $classeCss = 'ok';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Risultato GET / POST</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .box { background: #fff; padding: 20px; border-radius: 8px; max-width: 720px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); margin-bottom: 18px; }
        .ok { border-left: 5px solid #166534; background: #f0fdf4; padding: 12px; }
        .errore { border-left: 5px solid #991b1b; background: #fef2f2; padding: 12px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; background: #1e4b73; color: #fff; font-size: 0.85em; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Risultato dell'invio <span class="badge">Metodo <?= htmlspecialchars($metodo) ?></span></h1>

        <p class="<?= $classeCss ?>"><?= $messaggio ?></p>

        <?php if (!$datiMancanti && !$cfValido): ?>
            <p><small>Lunghezza ricevuta: <?= strlen($codiceFiscale) ?> caratteri (attesi esattamente 16).</small></p>
        <?php endif; ?>

        <p><a href="index.php">&larr; Torna alla form iniziale</a></p>
    </div>

    <div class="box">
        <h2>Differenze principali e casi d'uso: GET vs POST</h2>
        <p>
            Il metodo <strong>GET</strong> invia i dati accodandoli all'URL (query string), quindi è visibile nella barra
            degli indirizzi, ha una lunghezza massima limitata e permette di salvare la pagina tra i preferiti. È ideale
            per ricerche, filtri e richieste di lettura che non modificano i dati sul server.
        </p>
        <p>
            Il metodo <strong>POST</strong> trasporta i dati nel corpo (body) della richiesta HTTP: non compaiono nell'URL,
            consente di inviare molti più dati (inclusi file caricati dall'utente) ed è la scelta corretta per form con
            dati personali, login, inserimento o modifica di record sul server. Nota: POST da solo non cifra i dati;
            per la sicurezza vera su rete è sempre necessario il protocollo HTTPS.
        </p>
    </div>
</body>
</html>
```

> [!NOTE]
> Ogni valore stampato è protetto con `htmlspecialchars()` contro XSS; `trim()` e `strtoupper()` normalizzano spazi accidentali e minuscole.

## 3. Casi di test consigliati

- [ ] Invia `RSSMRA80A01H501U` (16 caratteri) con **GET** e osserva i parametri nella barra degli indirizzi.
- [ ] Ripeti con **POST** e verifica che l'URL resti pulito.
- [ ] Inserisci un codice fiscale di 10 o 20 caratteri: deve apparire `Ciao sono <nome cognome> ed il mio codice fiscale è errato.`.
