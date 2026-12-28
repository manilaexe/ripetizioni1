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
