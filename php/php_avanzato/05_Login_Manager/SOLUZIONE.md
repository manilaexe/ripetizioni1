# Esercizio 5 — Soluzione commentata (Login Manager)

[← Torna al README](../README.md) · [Consegna originale](./CONSEGNA.md)

## 1. Perché usare un'interfaccia (`interface`)?

Separare [LoginInterface.php](./modulo_login/LoginInterface.php) (il contratto dei metodi pubblici) da [LoginManager.php](./modulo_login/LoginManager.php) (l'implementazione concreta con sessioni) rende il modulo riutilizzabile: in futuro si può cambiare backend di autenticazione (database, cookie, OAuth) implementando la stessa interfaccia senza riscrivere le pagine HTML.

| Metodo richiesto | Firma in `LoginInterface` | Comportamento |
| :--- | :--- | :--- |
| 1. Rendering form / logout | `renderLoginForm($action, $errore): string` | Non loggato → form `Username` / `Password` / `Accedi`; loggato → pulsante `Disconnetti` |
| 2. Verifica credenziali | `login($username, $password): bool` | Verifica password hashata, aggiorna stato, ritorna `true`/`false` |
| 3. Logout | `logout(): void` | Resetta stato di login e rimuove `$_SESSION[$chiaveSessione]` |
| 4. Getter / Setter stato | `isLogged(): bool` / `setLogged(...): void` | Legge e imposta lo stato autenticato e i metadati utente |

> [!NOTE]
> **Chiave di sessione univoca (`$chiaveSessione`):** passando `'ospedale_auth'` in Ospedale e `'magazzino_auth'` in Magazzino, i due progetti possono girare sullo stesso host senza sovrascriversi lo stato di login.

## 2. Modulo generico riutilizzabile (`modulo_login/`)

### [modulo_login/LoginInterface.php](./modulo_login/LoginInterface.php)

```php
<?php
/**
 * File: LoginInterface.php
 * Definisce il contratto generico per qualsiasi gestore di login.
 * Grazie all'interfaccia, in futuro si potrà sostituire SessionLoginManager
 * con un DatabaseLoginManager o CookieLoginManager senza cambiare le pagine PHP.
 */
interface LoginInterface
{
    /**
     * Metodo 1: restituisce l'HTML della form di login se non loggato,
     * oppure il pulsante "Disconnetti" se già loggato.
     */
    public function renderLoginForm(string $action = '', string $errore = ''): string;

    /**
     * Metodo 2: verifica username e password e aggiorna lo stato se validi.
     * Restituisce true se l'autenticazione riesce, false altrimenti.
     */
    public function login(string $username, string $password): bool;

    /**
     * Metodo 3: esegue il logout dell'utente corrente.
     */
    public function logout(): void;

    /**
     * Metodo 4 (get): restituisce lo stato loggato/non loggato.
     */
    public function isLogged(): bool;

    /**
     * Metodo 4 (set): imposta lo stato loggato/non loggato.
     */
    public function setLogged(bool $logged, ?string $username = null, string $ruolo = 'user'): void;
}
```

### [modulo_login/LoginManager.php](./modulo_login/LoginManager.php)

```php
<?php
/**
 * File: LoginManager.php
 * Implementazione generica e riutilizzabile basata su sessioni PHP.
 * Può essere inclusa in qualsiasi progetto passando al costruttore
 * l'array degli utenti autorizzati (username => ['password_hash' => ..., 'ruolo' => ...]).
 */
require_once __DIR__ . '/LoginInterface.php';

class LoginManager implements LoginInterface
{
    private array $utenti;
    private string $chiaveSessione;

    /**
     * @param array<string, array{password_hash: string, ruolo: string}> $utenti
     * @param string $chiaveSessione Prefisso univoco per evitare conflitti se più app girano sullo stesso dominio
     */
    public function __construct(array $utenti, string $chiaveSessione = 'app_login')
    {
        $this->utenti = $utenti;
        $this->chiaveSessione = $chiaveSessione;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Metodo 1: rendering della form (non loggato) oppure del pulsante "Disconnetti" (loggato).
     */
    public function renderLoginForm(string $action = '', string $errore = ''): string
    {
        $actionEscaped = htmlspecialchars($action);

        if ($this->isLogged()) {
            $user = htmlspecialchars($this->getUsername() ?? '');
            $ruolo = htmlspecialchars($this->getRuolo());
            return '<div style="display:inline-flex;align-items:center;gap:12px;">'
                . '<span>Utente: <strong>' . $user . '</strong> (' . $ruolo . ')</span>'
                . '<form method="POST" action="' . $actionEscaped . '" style="margin:0;">'
                . '<input type="hidden" name="login_action" value="logout">'
                . '<button type="submit" style="background:#dc2626;color:#fff;border:none;padding:7px 14px;border-radius:4px;cursor:pointer;">Disconnetti</button>'
                . '</form>'
                . '</div>';
        }

        $html = '<form method="POST" action="' . $actionEscaped . '" style="max-width:340px;background:#fff;padding:20px;border-radius:8px;box-shadow:0 1px 6px rgba(0,0,0,0.1);">';
        if ($errore !== '') {
            $html .= '<div style="background:#fef2f2;color:#991b1b;padding:8px;border-left:4px solid #991b1b;margin-bottom:10px;">'
                . htmlspecialchars($errore) . '</div>';
        }
        $html .= '<input type="hidden" name="login_action" value="login">';
        $html .= '<label style="display:block;font-weight:bold;margin-top:8px;">Username</label>';
        $html .= '<input type="text" name="username" required style="width:100%;padding:8px;box-sizing:border-box;margin-top:4px;">';
        $html .= '<label style="display:block;font-weight:bold;margin-top:10px;">Password</label>';
        $html .= '<input type="password" name="password" required style="width:100%;padding:8px;box-sizing:border-box;margin-top:4px;">';
        $html .= '<button type="submit" style="width:100%;margin-top:14px;padding:10px;background:#1e4b73;color:#fff;border:none;border-radius:4px;cursor:pointer;">Accedi</button>';
        $html .= '</form>';
        return $html;
    }

    /**
     * Metodo 2: inserimento e verifica username/password con restituzione boolean.
     */
    public function login(string $username, string $password): bool
    {
        $username = trim($username);
        if ($username === '' || $password === '') {
            return false;
        }
        if (isset($this->utenti[$username]) && password_verify($password, $this->utenti[$username]['password_hash'])) {
            session_regenerate_id(true);
            $this->setLogged(true, $username, $this->utenti[$username]['ruolo']);
            return true;
        }
        return false;
    }

    /**
     * Metodo 3: logout e pulizia completa dello stato di login in sessione.
     */
    public function logout(): void
    {
        $this->setLogged(false);
        unset($_SESSION[$this->chiaveSessione]);
    }

    /**
     * Metodo 4 (get): restituisce true se l'utente risulta autenticato.
     */
    public function isLogged(): bool
    {
        return isset($_SESSION[$this->chiaveSessione]['logged'])
            && $_SESSION[$this->chiaveSessione]['logged'] === true;
    }

    /**
     * Metodo 4 (set): imposta lo stato di login e i metadati dell'utente.
     */
    public function setLogged(bool $logged, ?string $username = null, string $ruolo = 'user'): void
    {
        if (!$logged) {
            $_SESSION[$this->chiaveSessione] = [
                'logged' => false,
                'username' => null,
                'ruolo' => 'guest',
            ];
            return;
        }
        $_SESSION[$this->chiaveSessione] = [
            'logged' => true,
            'username' => $username,
            'ruolo' => $ruolo,
        ];
    }

    public function getUsername(): ?string
    {
        return $_SESSION[$this->chiaveSessione]['username'] ?? null;
    }

    public function getRuolo(): string
    {
        return $_SESSION[$this->chiaveSessione]['ruolo'] ?? 'guest';
    }

    public function isAdmin(): bool
    {
        return $this->isLogged() && $this->getRuolo() === 'admin';
    }

    /**
     * Helper opzionale: elabora automaticamente le richieste POST di login/logout
     * generate dal metodo renderLoginForm().
     */
    public function gestisciRichiesta(): string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['login_action'])) {
            return '';
        }
        if ($_POST['login_action'] === 'logout') {
            $this->logout();
            return '';
        }
        if ($_POST['login_action'] === 'login') {
            $ok = $this->login($_POST['username'] ?? '', $_POST['password'] ?? '');
            return $ok ? '' : 'Username o password non validi.';
        }
        return '';
    }
}
```

## 3. Adattamento — Gestione Ospedale (Punto 5)

### [ospedale_con_manager/bootstrap.php](./ospedale_con_manager/bootstrap.php)

```php
<?php
/**
 * File: bootstrap.php (Ospedale con LoginManager)
 * Istanzia una sola volta il modulo generico LoginManager con gli utenti dell'ospedale.
 */
require_once __DIR__ . '/LoginManager.php';

$utentiOspedale = [
    'admin' => ['password_hash' => password_hash('admin123', PASSWORD_DEFAULT), 'ruolo' => 'admin'],
    'mario' => ['password_hash' => password_hash('user123', PASSWORD_DEFAULT), 'ruolo' => 'user'],
];

$auth = new LoginManager($utentiOspedale, 'ospedale_auth');

if (!isset($_SESSION['osp_medici'])) {
    $_SESSION['osp_medici'] = [
        ['nome' => 'Franco Franchi', 'reparto' => 'Chirurgia', 'turno' => 'Mattina'],
        ['nome' => 'Elena Verdi', 'reparto' => 'Cardiologia', 'turno' => 'Pomeriggio'],
    ];
}
if (!isset($_SESSION['osp_prenotazioni'])) {
    $_SESSION['osp_prenotazioni'] = [];
}
```

### [ospedale_con_manager/index.php](./ospedale_con_manager/index.php)

```php
<?php
/**
 * File: index.php (Ospedale adattato con LoginManager)
 * Punto 5: utilizza renderLoginForm(), gestisciRichiesta(), isLogged(), isAdmin().
 */
require_once __DIR__ . '/bootstrap.php';

$erroreLogin = $auth->gestisciRichiesta();
$messaggio = '';

// Azione prenotazione visita (utente loggato)
if ($auth->isLogged() && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['azione'] ?? '') === 'prenota') {
    $medico = trim($_POST['medico'] ?? '');
    $data = trim($_POST['data'] ?? '');
    if ($medico !== '' && $data !== '') {
        $_SESSION['osp_prenotazioni'][] = "$data - $medico (utente: " . $auth->getUsername() . ")";
        $messaggio = 'Visita prenotata!';
    }
}

// Azione inserimento medico/turno (solo admin)
if ($auth->isAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['azione'] ?? '') === 'nuovo_medico') {
    $nome = trim($_POST['nome'] ?? '');
    $reparto = trim($_POST['reparto'] ?? '');
    $turno = trim($_POST['turno'] ?? '');
    if ($nome !== '' && $reparto !== '') {
        $_SESSION['osp_medici'][] = ['nome' => $nome, 'reparto' => $reparto, 'turno' => $turno];
        $messaggio = 'Nuovo medico aggiunto!';
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ospedale con LoginManager</title>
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
        <strong>Gestione Ospedale (con LoginManager)</strong>
        <?php if ($auth->isLogged()): ?>
            <?= $auth->renderLoginForm('index.php') ?>
        <?php endif; ?>
    </div>

    <?php if (!$auth->isLogged()): ?>
        <h2>Accedi per continuare</h2>
        <?= $auth->renderLoginForm('index.php', $erroreLogin) ?>
        <p><small>Test: <code>admin / admin123</code> oppure <code>mario / user123</code></small></p>
    <?php else: ?>
        <?php if ($messaggio !== ''): ?><div class="ok"><?= htmlspecialchars($messaggio) ?></div><?php endif; ?>

        <div class="card">
            <h2>Anagrafica Medici e Turni</h2>
            <table>
                <thead><tr><th>Nome</th><th>Reparto</th><th>Turno</th></tr></thead>
                <tbody>
                    <?php foreach ($_SESSION['osp_medici'] as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['nome']) ?></td>
                            <td><?= htmlspecialchars($m['reparto']) ?></td>
                            <td><?= htmlspecialchars($m['turno']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Prenota una visita</h2>
            <form method="POST" action="index.php">
                <input type="hidden" name="azione" value="prenota">
                <select name="medico">
                    <?php foreach ($_SESSION['osp_medici'] as $m): ?>
                        <option><?= htmlspecialchars($m['nome'] . ' - ' . $m['reparto']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="date" name="data" required>
                <button type="submit">Prenota</button>
            </form>
            <?php if (!empty($_SESSION['osp_prenotazioni'])): ?>
                <ul><?php foreach ($_SESSION['osp_prenotazioni'] as $p): ?><li><?= htmlspecialchars($p) ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
        </div>

        <?php if ($auth->isAdmin()): ?>
            <div class="card">
                <h2>Aggiungi medico / turno (Solo Admin)</h2>
                <form method="POST" action="index.php">
                    <input type="hidden" name="azione" value="nuovo_medico">
                    <input type="text" name="nome" placeholder="Nome e Cognome" required>
                    <input type="text" name="reparto" placeholder="Reparto" required>
                    <select name="turno"><option>Mattina</option><option>Pomeriggio</option><option>Notte</option></select>
                    <button type="submit">Aggiungi</button>
                </form>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
```

## 4. Adattamento — Gestione Magazzino (Punto 6)

### [magazzino_con_manager/bootstrap.php](./magazzino_con_manager/bootstrap.php)

```php
<?php
/**
 * File: bootstrap.php (Magazzino con LoginManager)
 * Riutilizza esattamente lo stesso file LoginManager.php dell'ospedale!
 */
require_once __DIR__ . '/LoginManager.php';

$utentiMagazzino = [
    'admin' => ['password_hash' => password_hash('admin123', PASSWORD_DEFAULT), 'ruolo' => 'admin'],
    'luca' => ['password_hash' => password_hash('user123', PASSWORD_DEFAULT), 'ruolo' => 'user'],
];

$auth = new LoginManager($utentiMagazzino, 'magazzino_auth');

if (!isset($_SESSION['mag_articoli'])) {
    $_SESSION['mag_articoli'] = [
        ['codice' => 'EL-100', 'nome' => 'Mouse wireless', 'categoria' => 'elettronica', 'armadio' => 2, 'stanza' => 1],
    ];
}
```

### [magazzino_con_manager/index.php](./magazzino_con_manager/index.php)

```php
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
```

## 5. Credenziali di prova

- **Ospedale:** `admin` / `admin123` (admin) · `mario` / `user123` (base)
- **Magazzino:** `admin` / `admin123` (admin) · `luca` / `user123` (base)
