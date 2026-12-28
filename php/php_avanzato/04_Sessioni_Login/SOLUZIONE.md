# Esercizio 4 — Soluzione commentata (Sessioni PHP e form di login)

[← Torna al README](../README.md) · [Consegna originale](./CONSEGNA.md)

## 1. Le 3 condizioni di accesso

| Condizione | Controllo in PHP | Cosa abilita |
| :--- | :--- | :--- |
| 1. Sessione attiva | `session_status() === PHP_SESSION_ACTIVE` | Consente lettura/scrittura di `$_SESSION` |
| 2. Utente autenticato | `isset($_SESSION['logged']) && $_SESSION['logged'] === true` | Funzioni base (Ospedale: prenotazione visita; Magazzino: sola lettura inventario) |
| 3. Utente `admin` | `isset($_SESSION['ruolo']) && $_SESSION['ruolo'] === 'admin'` | Funzioni avanzate (Ospedale: anagrafica/turni; Magazzino: form dinamica e salvataggio) |

## 2. Credenziali di prova

| Applicazione | Account Admin | Account Base | Gestione errori |
| :--- | :--- | :--- | :--- |
| [ospedale_sessioni/](./ospedale_sessioni/) | `admin` / `admin123` | `mario` / `user123` | Accesso diretto → redirect login; non-admin su `gestione_admin.php` → HTTP 403 |
| [magazzino_sessioni/](./magazzino_sessioni/) | `admin` / `admin123` | `luca` / `user123` | Credenziali errate/vuote → alert; non-admin su inserimento/riepilogo → HTTP 403 |

> [!TIP]
> **Buone pratiche adottate:** `session_regenerate_id(true)` al login (contro *session fixation*), `password_hash()` / `password_verify()`, distruzione completa di sessione e cookie in `logout.php`, e `session_start()` richiamato prima di ogni output HTML.

## 3. Progetto A — Ospedale con sessioni

### [ospedale_sessioni/auth_config.php](./ospedale_sessioni/auth_config.php)

```php
<?php
/**
 * File: auth_config.php (Ospedale con sessioni)
 * Contiene le credenziali fittizie cifrate con password_hash() e
 * helper condivisi per verificare sessione, login e ruolo admin.
 *
 * Utenti di prova:
 * - admin / admin123  (ruolo: admin)
 * - mario / user123   (ruolo: user)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Array utenti simulato (in produzione risiede in un database).
// Le password sono hashate con password_hash(..., PASSWORD_DEFAULT) così non sono in chiaro.
function getUtentiOspedale(): array
{
    static $utenti = null;
    if ($utenti === null) {
        $utenti = [
            'admin' => [
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'ruolo' => 'admin',
                'nome_visualizzato' => 'Amministratore Ospedale',
            ],
            'mario' => [
                'password_hash' => password_hash('user123', PASSWORD_DEFAULT),
                'ruolo' => 'user',
                'nome_visualizzato' => 'Mario Rossi (Paziente)',
            ],
        ];
    }
    return $utenti;
}

/**
 * Verifica Condizione 1 (sessione attiva) e Condizione 2 (logged === true).
 */
function verificaLogin(): void
{
    if (
        session_status() !== PHP_SESSION_ACTIVE ||
        !isset($_SESSION['logged']) ||
        $_SESSION['logged'] !== true
    ) {
        header('Location: login.php?errore=non_loggato');
        exit;
    }
}

/**
 * Verifica Condizione 3: l'utente loggato deve essere anche di tipo "admin".
 */
function verificaAdmin(): void
{
    verificaLogin();
    if (!isset($_SESSION['ruolo']) || $_SESSION['ruolo'] !== 'admin') {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="it"><head><meta charset="UTF-8"><title>Accesso negato</title></head><body style="font-family:Arial;margin:24px;">';
        echo '<h2>403 - Accesso negato</h2><p>Questa funzione avanzata è riservata agli utenti amministratori.</p>';
        echo '<a href="index.php">&larr; Torna alla home</a></body></html>';
        exit;
    }
}

/**
 * Renderizza la barra superiore con il pulsante Logout in alto a destra
 * quando esiste un login attivo.
 */
function renderHeader(string $titolo): void
{
    echo '<div style="display:flex;justify-content:space-between;align-items:center;background:#1e4b73;color:#fff;padding:12px 20px;border-radius:8px;margin-bottom:20px;">';
    echo '<div><strong>' . htmlspecialchars($titolo) . '</strong>';
    if (!empty($_SESSION['logged'])) {
        echo ' &nbsp;|&nbsp; <small>Utente: ' . htmlspecialchars($_SESSION['username'] ?? '') . ' (' . htmlspecialchars($_SESSION['ruolo'] ?? '') . ')</small>';
    }
    echo '</div>';
    if (!empty($_SESSION['logged'])) {
        echo '<form action="logout.php" method="POST" style="margin:0;">'
            . '<button type="submit" style="background:#dc2626;color:#fff;border:none;padding:7px 14px;border-radius:4px;cursor:pointer;">Logout</button>'
            . '</form>';
    }
    echo '</div>';
}

// Dati di esempio condivisi in sessione per rendere interattive prenotazioni e inserimenti
if (!isset($_SESSION['anagrafica_ospedale'])) {
    $_SESSION['anagrafica_ospedale'] = [
        'medici' => [
            ['nome' => 'Franco', 'cognome' => 'Franchi', 'reparto' => 'Chirurgia', 'turno' => 'Mattina'],
            ['nome' => 'Elena', 'cognome' => 'Verdi', 'reparto' => 'Cardiologia', 'turno' => 'Pomeriggio'],
        ],
        'infermieri' => [
            ['nome' => 'Dipti', 'cognome' => 'Gutierrez', 'reparto' => 'Pronto Soccorso', 'turno' => 'Mattina'],
        ],
        'pazienti' => [
            ['nome' => 'Mattia', 'cognome' => 'Falcone', 'diagnosi' => 'Controllo setto nasale'],
        ],
        'prenotazioni' => [],
    ];
}
```

### [ospedale_sessioni/login.php](./ospedale_sessioni/login.php)

```php
<?php
/**
 * File: login.php (Ospedale con sessioni)
 * Unica pagina pubblica: gestisce sia la visualizzazione della form sia l'invio POST.
 */
require_once __DIR__ . '/auth_config.php';

// Se già loggato, rimanda direttamente alla home applicativa
if (!empty($_SESSION['logged']) && $_SESSION['logged'] === true) {
    header('Location: index.php');
    exit;
}

$errore = '';
$messaggio = '';

// Messaggi provenienti da redirect (es. accesso non autorizzato o logout)
if (isset($_GET['errore']) && $_GET['errore'] === 'non_loggato') {
    $errore = 'Devi prima effettuare il login per accedere alle pagine dell\'ospedale.';
}
if (isset($_GET['logout'])) {
    $messaggio = 'Logout effettuato correttamente.';
}

// Gestione dell'invio della form di login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errore = 'Inserisci sia username sia password.';
    } else {
        $utenti = getUtentiOspedale();

        // Verifica esistenza utente e corrispondenza hash password
        if (isset($utenti[$username]) && password_verify($password, $utenti[$username]['password_hash'])) {
            // Rigenera l'ID di sessione per prevenire attacchi di session fixation
            session_regenerate_id(true);

            $_SESSION['logged'] = true;                  // Condizione 2
            $_SESSION['username'] = $username;
            $_SESSION['ruolo'] = $utenti[$username]['ruolo']; // Condizione 3 ("admin" o "user")

            header('Location: index.php');
            exit;
        } else {
            $errore = 'Credenziali errate o utente inesistente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login - Gestione Ospedale</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .box { background: #fff; padding: 24px; border-radius: 8px; max-width: 380px; margin: 40px auto; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { width: 100%; margin-top: 16px; padding: 10px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .errore { background: #fef2f2; color: #991b1b; padding: 10px; border-left: 4px solid #991b1b; margin-bottom: 12px; }
        .ok { background: #f0fdf4; color: #166534; padding: 10px; border-left: 4px solid #166534; margin-bottom: 12px; }
        .hint { font-size: 0.85em; color: #475569; margin-top: 14px; background: #f1f5f9; padding: 10px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Login Ospedale</h1>

        <?php if ($errore !== ''): ?>
            <div class="errore"><?= htmlspecialchars($errore) ?></div>
        <?php endif; ?>
        <?php if ($messaggio !== ''): ?>
            <div class="ok"><?= htmlspecialchars($messaggio) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Accedi</button>
        </form>

        <div class="hint">
            <strong>Credenziali di test:</strong><br>
            Admin: <code>admin</code> / <code>admin123</code><br>
            Utente base: <code>mario</code> / <code>user123</code>
        </div>
    </div>
</body>
</html>
```

### [ospedale_sessioni/logout.php](./ospedale_sessioni/logout.php)

```php
<?php
/**
 * File: logout.php (Ospedale con sessioni)
 * Svuota $_SESSION, elimina il cookie di sessione e distrugge la sessione sul server.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();
header('Location: login.php?logout=1');
exit;
```

### [ospedale_sessioni/index.php](./ospedale_sessioni/index.php)

```php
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
```

### [ospedale_sessioni/gestione_admin.php](./ospedale_sessioni/gestione_admin.php)

```php
<?php
/**
 * File: gestione_admin.php (Ospedale con sessioni)
 * Funzione avanzata protetta sia da verificaLogin() sia da verificaAdmin().
 */
require_once __DIR__ . '/auth_config.php';
verificaAdmin();

$esito = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $nome = trim($_POST['nome'] ?? '');
    $cognome = trim($_POST['cognome'] ?? '');
    $reparto = trim($_POST['reparto'] ?? '');
    $turno = trim($_POST['turno'] ?? 'Mattina');

    if ($nome !== '' && $cognome !== '') {
        if ($tipo === 'medico') {
            $_SESSION['anagrafica_ospedale']['medici'][] = [
                'nome' => $nome, 'cognome' => $cognome, 'reparto' => $reparto, 'turno' => $turno
            ];
            $esito = 'Nuovo medico inserito!';
        } elseif ($tipo === 'infermiere') {
            $_SESSION['anagrafica_ospedale']['infermieri'][] = [
                'nome' => $nome, 'cognome' => $cognome, 'reparto' => $reparto, 'turno' => $turno
            ];
            $esito = 'Nuovo infermiere inserito!';
        } elseif ($tipo === 'paziente') {
            $_SESSION['anagrafica_ospedale']['pazienti'][] = [
                'nome' => $nome, 'cognome' => $cognome, 'diagnosi' => $reparto
            ];
            $esito = 'Nuovo paziente inserito!';
        }
    }
}
$dati = $_SESSION['anagrafica_ospedale'];
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Admin - Ospedale</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .card { background: #fff; padding: 18px; border-radius: 8px; margin-bottom: 18px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        input, select { padding: 7px; margin: 4px 8px 8px 0; }
        button { padding: 8px 14px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .ok { background: #f0fdf4; color: #166534; padding: 8px; border-left: 4px solid #166534; margin-bottom: 10px; }
    </style>
</head>
<body>
    <?php renderHeader('Gestione Anagrafica e Turni (Solo Admin)'); ?>
    <p><a href="index.php">&larr; Torna alla home</a></p>

    <div class="card">
        <h2>Inserisci nuovo record anagrafico / turno</h2>
        <?php if ($esito !== ''): ?>
            <div class="ok"><?= htmlspecialchars($esito) ?></div>
        <?php endif; ?>
        <form action="gestione_admin.php" method="POST">
            <select name="tipo">
                <option value="medico">Medico</option>
                <option value="infermiere">Infermiere</option>
                <option value="paziente">Paziente</option>
            </select>
            <input type="text" name="nome" placeholder="Nome" required>
            <input type="text" name="cognome" placeholder="Cognome" required>
            <input type="text" name="reparto" placeholder="Reparto o Diagnosi (paziente)" required>
            <select name="turno">
                <option value="Mattina">Mattina</option>
                <option value="Pomeriggio">Pomeriggio</option>
                <option value="Notte">Notte</option>
            </select>
            <button type="submit">Salva</button>
        </form>
    </div>

    <div class="card">
        <h3>Riepilogo attuale</h3>
        <p><strong>Medici:</strong> <?= count($dati['medici']) ?> | <strong>Infermieri:</strong> <?= count($dati['infermieri']) ?> | <strong>Pazienti:</strong> <?= count($dati['pazienti']) ?></p>
    </div>
</body>
</html>
```

## 4. Progetto B — Magazzino con sessioni

### [magazzino_sessioni/auth_config.php](./magazzino_sessioni/auth_config.php)

```php
<?php
/**
 * File: auth_config.php (Magazzino con sessioni)
 * Utenti di prova:
 * - admin / admin123  (ruolo: admin -> visualizza e inserisce prodotti)
 * - luca  / user123   (ruolo: user  -> sola visualizzazione inventario)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getUtentiMagazzino(): array
{
    static $utenti = null;
    if ($utenti === null) {
        $utenti = [
            'admin' => [
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'ruolo' => 'admin',
            ],
            'luca' => [
                'password_hash' => password_hash('user123', PASSWORD_DEFAULT),
                'ruolo' => 'user',
            ],
        ];
    }
    return $utenti;
}

function verificaLogin(): void
{
    if (
        session_status() !== PHP_SESSION_ACTIVE ||
        !isset($_SESSION['logged']) ||
        $_SESSION['logged'] !== true
    ) {
        header('Location: login.php?errore=non_loggato');
        exit;
    }
}

function verificaAdmin(): void
{
    verificaLogin();
    if (!isset($_SESSION['ruolo']) || $_SESSION['ruolo'] !== 'admin') {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="it"><head><meta charset="UTF-8"><title>Accesso negato</title></head><body style="font-family:Arial;margin:24px;">';
        echo '<h2>403 - Accesso negato</h2><p>Solo un amministratore può inserire nuovi prodotti nel magazzino.</p>';
        echo '<a href="index.php">&larr; Torna all\'inventario</a></body></html>';
        exit;
    }
}

function renderHeader(string $titolo): void
{
    echo '<div style="display:flex;justify-content:space-between;align-items:center;background:#1e4b73;color:#fff;padding:12px 20px;border-radius:8px;margin-bottom:20px;">';
    echo '<div><strong>' . htmlspecialchars($titolo) . '</strong>';
    if (!empty($_SESSION['logged'])) {
        echo ' &nbsp;|&nbsp; <small>Utente: ' . htmlspecialchars($_SESSION['username'] ?? '') . ' (' . htmlspecialchars($_SESSION['ruolo'] ?? '') . ')</small>';
    }
    echo '</div>';
    if (!empty($_SESSION['logged'])) {
        echo '<form action="logout.php" method="POST" style="margin:0;">'
            . '<button type="submit" style="background:#dc2626;color:#fff;border:none;padding:7px 14px;border-radius:4px;cursor:pointer;">Logout</button>'
            . '</form>';
    }
    echo '</div>';
}

// Inventario iniziale persistito nella sessione
if (!isset($_SESSION['inventario'])) {
    $_SESSION['inventario'] = [
        ['codice' => 'EL-001', 'nome' => 'Tastiera meccanica', 'categoria' => 'elettronica', 'numeroArmadio' => 1, 'numeroStanza' => 2],
        ['codice' => 'CS-014', 'nome' => 'Set bicchieri', 'categoria' => 'casalinghi', 'numeroArmadio' => 3, 'numeroStanza' => 1],
    ];
}
```

### [magazzino_sessioni/login.php](./magazzino_sessioni/login.php)

```php
<?php
/**
 * File: login.php (Magazzino con sessioni)
 */
require_once __DIR__ . '/auth_config.php';

if (!empty($_SESSION['logged']) && $_SESSION['logged'] === true) {
    header('Location: index.php');
    exit;
}

$errore = '';
$messaggio = '';
if (isset($_GET['errore']) && $_GET['errore'] === 'non_loggato') {
    $errore = 'Sessione non attiva: effettua il login per accedere al magazzino.';
}
if (isset($_GET['logout'])) {
    $messaggio = 'Logout eseguito con successo.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $utenti = getUtentiMagazzino();

    if ($username === '' || $password === '') {
        $errore = 'Compila tutti i campi.';
    } elseif (isset($utenti[$username]) && password_verify($password, $utenti[$username]['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['logged'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['ruolo'] = $utenti[$username]['ruolo'];
        header('Location: index.php');
        exit;
    } else {
        $errore = 'Credenziali non valide.';
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login - Magazzino</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        .box { background: #fff; padding: 24px; border-radius: 8px; max-width: 380px; margin: 40px auto; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { width: 100%; margin-top: 16px; padding: 10px; background: #1e4b73; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .errore { background: #fef2f2; color: #991b1b; padding: 10px; border-left: 4px solid #991b1b; margin-bottom: 12px; }
        .ok { background: #f0fdf4; color: #166534; padding: 10px; border-left: 4px solid #166534; margin-bottom: 12px; }
        .hint { font-size: 0.85em; color: #475569; margin-top: 14px; background: #f1f5f9; padding: 10px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Login Magazzino</h1>
        <?php if ($errore !== ''): ?><div class="errore"><?= htmlspecialchars($errore) ?></div><?php endif; ?>
        <?php if ($messaggio !== ''): ?><div class="ok"><?= htmlspecialchars($messaggio) ?></div><?php endif; ?>
        <form action="login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Accedi</button>
        </form>
        <div class="hint">
            Admin: <code>admin</code> / <code>admin123</code><br>
            Utente base: <code>luca</code> / <code>user123</code>
        </div>
    </div>
</body>
</html>
```

### [magazzino_sessioni/logout.php](./magazzino_sessioni/logout.php)

```php
<?php
/**
 * File: logout.php (Magazzino con sessioni)
 * Svuota $_SESSION, elimina il cookie di sessione e distrugge la sessione sul server.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();
header('Location: login.php?logout=1');
exit;
```

### [magazzino_sessioni/index.php](./magazzino_sessioni/index.php)

```php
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
```

### [magazzino_sessioni/inserisci_articoli.php](./magazzino_sessioni/inserisci_articoli.php)

```php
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
```

### [magazzino_sessioni/riepilogo.php](./magazzino_sessioni/riepilogo.php)

```php
<?php
/**
 * File: riepilogo.php (Magazzino con sessioni)
 * Protetto da verificaAdmin(): aggiunge gli articoli all'inventario in sessione.
 */
require_once __DIR__ . '/auth_config.php';
verificaAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['N'])) {
    header('Location: index.php');
    exit;
}

$N = max(1, min(20, (int)$_POST['N']));
$categorieAmmesse = ['elettronica', 'casalinghi', 'altro'];
for ($i = 1; $i <= $N; $i++) {
    $cat = $_POST['categoria' . $i] ?? 'altro';
    if (!in_array($cat, $categorieAmmesse, true)) {
        $cat = 'altro';
    }
    $_SESSION['inventario'][] = [
        'codice' => trim($_POST['codice' . $i] ?? ''),
        'nome' => trim($_POST['nome' . $i] ?? ''),
        'categoria' => $cat,
        'numeroArmadio' => (int)($_POST['numeroArmadio' . $i] ?? 0),
        'numeroStanza' => (int)($_POST['numeroStanza' . $i] ?? 0),
    ];
}

header('Location: index.php');
exit;
```

## 5. Checklist di verifica

- [ ] Aprire `index.php` senza login → redirect automatico a `login.php`.
- [ ] Entrare con credenziali errate → messaggio di errore chiaro.
- [ ] Accedere come utente base e provare ad aprire direttamente le pagine admin da URL → `403 Accesso negato`.
- [ ] Eseguire logout dal pulsante in alto a destra e verificare che il rientro richieda nuovamente le credenziali.
