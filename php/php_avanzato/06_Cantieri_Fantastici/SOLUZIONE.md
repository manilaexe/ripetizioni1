# Esercizio 6 — Soluzione commentata (Cantieri fantastici anche qui)

[← Torna al README](../README.md) · [Consegna originale](./CONSEGNA.md)

## 1. Dove vengono salvati i dati?

Come richiesto dalla consegna, l'applicazione combina due meccanismi distinti:

| Dato | Meccanismo | Sicurezza / Ciclo di vita |
| :--- | :--- | :--- |
| Login utente e ruolo | Cookie `cantieri_5ain_auth` | Base64 JSON + firma HMAC-SHA256, `HttpOnly`, `SameSite=Lax`; distrutto al logout |
| Lista cantieri aperti | `$_SESSION['cantieri']` | Array associativi (evita problemi di serializzazione/autoload di oggetti) |
| Lista sopralluoghi | `$_SESSION['sopralluoghi']` | Array associativi stampati nella seconda tabella separata in `index.php` |

| Account | Password | Ruolo | Permessi |
| :--- | :--- | :--- | :--- |
| `capocantiere` | `capo123` | `capocantiere` | Visualizza tabelle + inserisce cantieri e sopralluoghi |
| `operaio` | `operaio123` | `operaio` | Sola visualizzazione stampe (`HTTP 403` se apre `crea_*.php` da URL) |

> [!TIP]
> **Perché firmare il cookie con HMAC-SHA256?** A differenza di `$_SESSION` (lato server), un cookie è modificabile dal browser tramite DevTools. Con `hash_hmac('sha256', ...)` e verifica timing-safe `hash_equals()`, un operaio non può falsificare il proprio ruolo cambiandolo in `capocantiere`.

## 2. Codice sorgente commentato

### [LoginCookieManager.php](./LoginCookieManager.php)

```php
<?php
/**
 * File: LoginCookieManager.php
 * Gestisce il login tramite COOKIE (come richiesto dall'ulteriore richiesta n. 2),
 * con firma HMAC-SHA256 affinché l'utente non possa alterare il proprio ruolo
 * modificando manualmente il contenuto del cookie dal browser.
 */
class LoginCookieManager
{
    private const COOKIE_NAME = 'cantieri_5ain_auth';
    // Chiave segreta di esempio per firmare il cookie (in produzione usare una variabile d'ambiente!)
    private const SECRET_KEY = 'chiave_segreta_didattica_5ain_cambiare_in_produzione';

    private array $utenti;
    private int $durataSecondi;

    public function __construct(array $utenti, int $durataSecondi = 3600)
    {
        $this->utenti = $utenti;
        $this->durataSecondi = $durataSecondi;
    }

    /**
     * Verifica username e password e, in caso positivo, crea il cookie di login firmato.
     */
    public function login(string $username, string $password): bool
    {
        $username = trim($username);
        if (!isset($this->utenti[$username])) {
            return false;
        }
        if (!password_verify($password, $this->utenti[$username]['password_hash'])) {
            return false;
        }

        $payload = json_encode([
            'username' => $username,
            'ruolo' => $this->utenti[$username]['ruolo'],
            'scadenza' => time() + $this->durataSecondi,
        ]);

        // Firma HMAC: garantisce integrità e autenticità del cookie
        $encoded = base64_encode($payload);
        $firma = hash_hmac('sha256', $encoded, self::SECRET_KEY);
        $valoreCookie = $encoded . '.' . $firma;

        setcookie(self::COOKIE_NAME, $valoreCookie, [
            'expires' => time() + $this->durataSecondi,
            'path' => '/',
            'httponly' => true,     // Non leggibile da JavaScript (riduce rischio XSS)
            'samesite' => 'Lax',
        ]);
        $_COOKIE[self::COOKIE_NAME] = $valoreCookie;
        return true;
    }

    /**
     * Distrugge il cookie di login impostando una scadenza nel passato.
     */
    public function logout(): void
    {
        setcookie(self::COOKIE_NAME, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[self::COOKIE_NAME]);
    }

    /**
     * Decodifica e verifica il cookie corrente; restituisce array dati o null se non valido/assente.
     */
    public function getUtenteCorrente(): ?array
    {
        if (empty($_COOKIE[self::COOKIE_NAME])) {
            return null;
        }
        $parti = explode('.', $_COOKIE[self::COOKIE_NAME], 2);
        if (count($parti) !== 2) {
            return null;
        }
        [$encoded, $firmaRicevuta] = $parti;
        $firmaAttesa = hash_hmac('sha256', $encoded, self::SECRET_KEY);

        // Confronto timing-safe contro timing attacks
        if (!hash_equals($firmaAttesa, $firmaRicevuta)) {
            return null;
        }
        $dati = json_decode(base64_decode($encoded, true) ?: '', true);
        if (!is_array($dati) || empty($dati['username']) || empty($dati['ruolo']) || ($dati['scadenza'] ?? 0) < time()) {
            return null;
        }
        return $dati;
    }

    public function isLogged(): bool
    {
        return $this->getUtenteCorrente() !== null;
    }

    public function getUsername(): ?string
    {
        return $this->getUtenteCorrente()['username'] ?? null;
    }

    public function getRuolo(): string
    {
        return $this->getUtenteCorrente()['ruolo'] ?? 'guest';
    }

    public function isCapocantiere(): bool
    {
        return $this->isLogged() && $this->getRuolo() === 'capocantiere';
    }
}
```

### [config.php](./config.php)

```php
<?php
/**
 * File: config.php
 * Inizializza la sessione (per memorizzare le liste di cantieri e sopralluoghi)
 * e il LoginCookieManager (per memorizzare il login tramite cookie).
 *
 * Credenziali di prova:
 * - capocantiere / capo123   (ruolo: capocantiere -> può visualizzare e inserire)
 * - operaio      / operaio123 (ruolo: operaio      -> può solo visualizzare le stampe)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/LoginCookieManager.php';

$utentiCantieri = [
    'capocantiere' => [
        'password_hash' => password_hash('capo123', PASSWORD_DEFAULT),
        'ruolo' => 'capocantiere',
    ],
    'operaio' => [
        'password_hash' => password_hash('operaio123', PASSWORD_DEFAULT),
        'ruolo' => 'operaio',
    ],
];

$auth = new LoginCookieManager($utentiCantieri);

// Ulteriore richiesta n. 1: liste memorizzate in $_SESSION come array associativi
// (usare array associativi evita problemi di serializzazione/autoload di oggetti in sessione).
if (!isset($_SESSION['cantieri'])) {
    $_SESSION['cantieri'] = [
        [
            'capoCantiere' => 'Ing. Luca Ferri',
            'indirizzo' => 'Via Roma 18, Bologna',
            'statoAvanzamentoLavori' => 'In corso (45%)',
            'cliente' => 'Immobiliare Sole Srl',
        ],
    ];
}
if (!isset($_SESSION['sopralluoghi'])) {
    $_SESSION['sopralluoghi'] = [
        [
            'nomeCognomeIncaricato' => 'Giulia Moretti',
            'indirizzo' => 'Corso Giovecca 90, Ferrara',
            'nomeCognomeCliente' => 'Paolo Conti',
        ],
    ];
}

/**
 * Ulteriore richiesta n. 4: ogni pagina (tranne login.php) è accessibile solo ai loggati.
 */
function richiediLogin(LoginCookieManager $auth): void
{
    if (!$auth->isLogged()) {
        header('Location: login.php?errore=non_loggato');
        exit;
    }
}

/**
 * Ulteriore richiesta n. 5: differenziazione dei permessi tra capocantiere e operaio.
 */
function richiediCapocantiere(LoginCookieManager $auth): void
{
    richiediLogin($auth);
    if (!$auth->isCapocantiere()) {
        http_response_code(403);
        echo '<!DOCTYPE html><html lang="it"><head><meta charset="UTF-8"><title>Accesso negato</title>'
            . '<link rel="stylesheet" href="style.css"></head><body>'
            . '<div class="card"><h2>403 - Accesso negato</h2>'
            . '<p>Il profilo <strong>operaio</strong> è abilitato alla sola visualizzazione delle stampe di cantieri e sopralluoghi.</p>'
            . '<a href="index.php">&larr; Torna alla pagina principale</a></div></body></html>';
        exit;
    }
}
```

### [login.php](./login.php)

```php
<?php
/**
 * File: login.php
 * Unica pagina accessibile anche senza cookie di login attivo.
 */
require_once __DIR__ . '/config.php';

if ($auth->isLogged()) {
    header('Location: index.php');
    exit;
}

$errore = '';
$messaggio = '';
if (isset($_GET['errore']) && $_GET['errore'] === 'non_loggato') {
    $errore = 'Accesso negato: devi effettuare il login per visualizzare questa pagina.';
}
if (isset($_GET['logout'])) {
    $messaggio = 'Logout effettuato: il cookie di autenticazione è stato eliminato.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($auth->login($username, $password)) {
        header('Location: index.php');
        exit;
    }
    $errore = 'Credenziali errate. Riprova.';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login - 5Ain costruzioni fantastiche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card" style="max-width: 420px; margin: 40px auto;">
        <h1>5Ain costruzioni fantastiche</h1>
        <p>Accesso dipendenti ufficio commerciale e cantiere</p>

        <?php if ($errore !== ''): ?><div class="errore"><?= htmlspecialchars($errore) ?></div><?php endif; ?>
        <?php if ($messaggio !== ''): ?><div class="ok"><?= htmlspecialchars($messaggio) ?></div><?php endif; ?>

        <form action="login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Accedi</button>
        </form>

        <p style="margin-top: 16px; font-size: 0.9em; color: #475569;">
            <strong>Account dimostrativi:</strong><br>
            Capocantiere: <code>capocantiere</code> / <code>capo123</code><br>
            Operaio: <code>operaio</code> / <code>operaio123</code>
        </p>
    </div>
</body>
</html>
```

### [logout.php](./logout.php)

```php
<?php
/**
 * File: logout.php
 * Distrugge il cookie di login come richiesto dall'ulteriore richiesta n. 2.
 */
require_once __DIR__ . '/config.php';
$auth->logout();
header('Location: login.php?logout=1');
exit;
```

### [index.php](./index.php)

```php
<?php
/**
 * File: index.php
 * Pagina principale protetta dal cookie di login.
 * Contiene:
 * - menu con le 3 voci: LOGOUT, crea cantiere, crea sopralluogo (le ultime 2 solo per capocantiere);
 * - due tabelle separate nella stessa pagina: cantieri aperti e sopralluoghi.
 */
require_once __DIR__ . '/config.php';
richiediLogin($auth);

$isCapocantiere = $auth->isCapocantiere();
$cantieri = $_SESSION['cantieri'];
$sopralluoghi = $_SESSION['sopralluoghi'];
$avviso = '';
if (isset($_GET['salvato'])) {
    $avviso = ($_GET['salvato'] === 'cantiere')
        ? 'Nuovo cantiere inserito correttamente!'
        : 'Nuovo sopralluogo inserito correttamente!';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>5Ain costruzioni fantastiche - Gestionale</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div>
            <strong>5Ain costruzioni fantastiche</strong>
            &nbsp;<span class="badge"><?= htmlspecialchars($auth->getUsername() . ' - ' . $auth->getRuolo()) ?></span>
        </div>
        <div>
            <!-- Menu con le 3 voci richieste -->
            <?php if ($isCapocantiere): ?>
                <a href="crea_cantiere.php">crea cantiere</a>
                <a href="crea_sopralluogo.php">crea sopralluogo</a>
            <?php endif; ?>
            <a href="logout.php" class="logout">LOGOUT</a>
        </div>
    </div>

    <?php if ($avviso !== ''): ?><div class="ok"><?= htmlspecialchars($avviso) ?></div><?php endif; ?>
    <?php if (!$isCapocantiere): ?>
        <div class="card"><em>Profilo operaio: hai accesso in sola lettura alla stampa di cantieri e sopralluoghi.</em></div>
    <?php endif; ?>

    <!-- Tabella 1: Cantieri aperti -->
    <div class="card">
        <h2>Cantieri aperti (<?= count($cantieri) ?>)</h2>
        <table>
            <thead>
                <tr>
                    <th>Capo cantiere</th>
                    <th>Indirizzo</th>
                    <th>Stato avanzamento lavori</th>
                    <th>Cliente</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($cantieri)): ?>
                    <tr><td colspan="4">Nessun cantiere inserito.</td></tr>
                <?php else: ?>
                    <?php foreach ($cantieri as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['capoCantiere']) ?></td>
                            <td><?= htmlspecialchars($c['indirizzo']) ?></td>
                            <td><?= htmlspecialchars($c['statoAvanzamentoLavori']) ?></td>
                            <td><?= htmlspecialchars($c['cliente']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Tabella 2: Sopralluoghi (elenco separato nella stessa pagina!) -->
    <div class="card">
        <h2>Sopralluoghi (<?= count($sopralluoghi) ?>)</h2>
        <table>
            <thead>
                <tr>
                    <th>Nome e cognome incaricato</th>
                    <th>Indirizzo</th>
                    <th>Nome e cognome cliente</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sopralluoghi)): ?>
                    <tr><td colspan="3">Nessun sopralluogo inserito.</td></tr>
                <?php else: ?>
                    <?php foreach ($sopralluoghi as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['nomeCognomeIncaricato']) ?></td>
                            <td><?= htmlspecialchars($s['indirizzo']) ?></td>
                            <td><?= htmlspecialchars($s['nomeCognomeCliente']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
```

### [crea_cantiere.php](./crea_cantiere.php)

```php
<?php
/**
 * File: crea_cantiere.php
 * Accessibile solo agli utenti loggati con ruolo "capocantiere".
 * Salva il nuovo cantiere in $_SESSION['cantieri'].
 */
require_once __DIR__ . '/config.php';
richiediCapocantiere($auth);

$errore = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $capoCantiere = trim($_POST['capoCantiere'] ?? '');
    $indirizzo = trim($_POST['indirizzo'] ?? '');
    $stato = trim($_POST['statoAvanzamentoLavori'] ?? '');
    $cliente = trim($_POST['cliente'] ?? '');

    if ($capoCantiere === '' || $indirizzo === '' || $stato === '' || $cliente === '') {
        $errore = 'Compila tutti i campi obbligatori del cantiere.';
    } else {
        $_SESSION['cantieri'][] = [
            'capoCantiere' => $capoCantiere,
            'indirizzo' => $indirizzo,
            'statoAvanzamentoLavori' => $stato,
            'cliente' => $cliente,
        ];
        header('Location: index.php?salvato=cantiere');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Crea Cantiere - 5Ain costruzioni fantastiche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <strong>Nuovo Cantiere</strong>
        <div>
            <a href="index.php">Home</a>
            <a href="crea_sopralluogo.php">crea sopralluogo</a>
            <a href="logout.php" class="logout">LOGOUT</a>
        </div>
    </div>

    <div class="card">
        <h2>Inserisci un nuovo cantiere</h2>
        <?php if ($errore !== ''): ?><div class="errore"><?= htmlspecialchars($errore) ?></div><?php endif; ?>

        <form action="crea_cantiere.php" method="POST">
            <label for="capoCantiere">Capo cantiere</label>
            <input type="text" id="capoCantiere" name="capoCantiere" required>

            <label for="indirizzo">Indirizzo</label>
            <input type="text" id="indirizzo" name="indirizzo" required>

            <label for="statoAvanzamentoLavori">Stato avanzamento lavori</label>
            <select id="statoAvanzamentoLavori" name="statoAvanzamentoLavori" required>
                <option value="Pianificato (0%)">Pianificato (0%)</option>
                <option value="Avviato (25%)">Avviato (25%)</option>
                <option value="In corso (50%)">In corso (50%)</option>
                <option value="Rifiniture (75%)">Rifiniture (75%)</option>
                <option value="Completato (100%)">Completato (100%)</option>
            </select>

            <label for="cliente">Cliente</label>
            <input type="text" id="cliente" name="cliente" required>

            <br>
            <button type="submit">Salva cantiere</button>
        </form>
    </div>
</body>
</html>
```

### [crea_sopralluogo.php](./crea_sopralluogo.php)

```php
<?php
/**
 * File: crea_sopralluogo.php
 * Accessibile solo agli utenti loggati con ruolo "capocantiere".
 * Salva il nuovo sopralluogo in $_SESSION['sopralluoghi'].
 */
require_once __DIR__ . '/config.php';
richiediCapocantiere($auth);

$errore = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $incaricato = trim($_POST['nomeCognomeIncaricato'] ?? '');
    $indirizzo = trim($_POST['indirizzo'] ?? '');
    $cliente = trim($_POST['nomeCognomeCliente'] ?? '');

    if ($incaricato === '' || $indirizzo === '' || $cliente === '') {
        $errore = 'Compila tutti i campi obbligatori del sopralluogo.';
    } else {
        $_SESSION['sopralluoghi'][] = [
            'nomeCognomeIncaricato' => $incaricato,
            'indirizzo' => $indirizzo,
            'nomeCognomeCliente' => $cliente,
        ];
        header('Location: index.php?salvato=sopralluogo');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Crea Sopralluogo - 5Ain costruzioni fantastiche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <strong>Nuovo Sopralluogo</strong>
        <div>
            <a href="index.php">Home</a>
            <a href="crea_cantiere.php">crea cantiere</a>
            <a href="logout.php" class="logout">LOGOUT</a>
        </div>
    </div>

    <div class="card">
        <h2>Inserisci un nuovo sopralluogo</h2>
        <?php if ($errore !== ''): ?><div class="errore"><?= htmlspecialchars($errore) ?></div><?php endif; ?>

        <form action="crea_sopralluogo.php" method="POST">
            <label for="incaricato">Nome e cognome incaricato</label>
            <input type="text" id="incaricato" name="nomeCognomeIncaricato" required>

            <label for="indirizzo">Indirizzo</label>
            <input type="text" id="indirizzo" name="indirizzo" required>

            <label for="cliente">Nome e cognome cliente</label>
            <input type="text" id="cliente" name="nomeCognomeCliente" required>

            <br>
            <button type="submit">Salva sopralluogo</button>
        </form>
    </div>
</body>
</html>
```

### [style.css](./style.css)

```css
body {
    font-family: Arial, sans-serif;
    margin: 24px;
    background: #f5f7fa;
    color: #1e293b;
}
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #1e3a5f;
    color: #fff;
    padding: 12px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 10px;
}
.navbar a {
    color: #fff;
    text-decoration: none;
    background: #2f5b91;
    padding: 7px 12px;
    border-radius: 4px;
    margin-right: 6px;
}
.navbar a.logout {
    background: #dc2626;
}
.navbar a:hover {
    opacity: 0.9;
}
.card {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
th, td {
    border: 1px solid #cbd5e1;
    padding: 8px 10px;
    text-align: left;
}
th {
    background: #1e3a5f;
    color: #fff;
}
tr:nth-child(even) td {
    background: #f8fafc;
}
label {
    display: block;
    font-weight: bold;
    margin-top: 10px;
}
input[type="text"], input[type="password"], select {
    width: 100%;
    max-width: 420px;
    padding: 8px;
    margin-top: 4px;
    box-sizing: border-box;
}
button {
    margin-top: 14px;
    padding: 10px 16px;
    background: #1e3a5f;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
.errore {
    background: #fef2f2;
    color: #991b1b;
    padding: 10px;
    border-left: 4px solid #991b1b;
    margin-bottom: 12px;
}
.ok {
    background: #f0fdf4;
    color: #166534;
    padding: 10px;
    border-left: 4px solid #166534;
    margin-bottom: 12px;
}
.badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 4px;
    background: #e2e8f0;
    color: #0f172a;
    font-size: 0.85em;
}
```

## 3. Checklist di verifica finale

- [ ] Aprire `index.php`, `crea_cantiere.php` o `crea_sopralluogo.php` senza login → redirect immediato a `login.php`.
- [ ] Entrare come `operaio` → nel menu compare solo `LOGOUT`; aprire `crea_cantiere.php` via URL → `403 Accesso negato`.
- [ ] Entrare come `capocantiere` → inserire 1 cantiere e 1 sopralluogo → entrambi appaiono nelle due tabelle separate in `index.php`.
- [ ] Cliccare `LOGOUT` → verificare in DevTools (`Application → Cookies`) che `cantieri_5ain_auth` sia eliminato.
