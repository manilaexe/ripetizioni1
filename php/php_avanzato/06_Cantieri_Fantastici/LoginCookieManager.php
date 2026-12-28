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
