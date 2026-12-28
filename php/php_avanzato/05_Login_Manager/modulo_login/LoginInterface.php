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
