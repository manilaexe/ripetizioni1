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
