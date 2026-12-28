<?php
/**
 * File: Medico.php
 * Rappresenta un medico. Estende Persona per ereditare $nome e $cognome.
 */
require_once __DIR__ . '/Persona.php';

class Medico extends Persona
{
    // Proprietà pubblica aggiuntiva
    public string $reparto;

    // Proprietà PRIVATA: accessibile solo dentro la classe Medico.
    // NON dovrà comparire nell'array restituito da toArray().
    private int $anni_servizio;

    /**
     * Costruttore: richiama il costruttore di Persona con parent::__construct()
     * e inizializza le proprietà specifiche del Medico.
     */
    public function __construct(string $nome, string $cognome, string $reparto, int $anni_servizio)
    {
        parent::__construct($nome, $cognome);
        $this->reparto = $reparto;
        $this->anni_servizio = $anni_servizio;
    }

    /**
     * Getter opzionale per leggere gli anni di servizio in modo controllato
     * dall'esterno, senza rendere pubblica la proprietà.
     */
    public function getAnniServizio(): int
    {
        return $this->anni_servizio;
    }

    /**
     * Punto 2: override di getPresentazione().
     * Formato: "Dott. nome cognome impiegato in reparto"
     * Esempio: "Dott. Franco Franchi impiegato in chirurgia"
     */
    public function getPresentazione(): string
    {
        return "Dott. " . parent::getPresentazione() . " impiegato in {$this->reparto}";
    }

    /**
     * Punto 3: riutilizza parent::toArray() e aggiunge solo le proprietà PUBBLICHE.
     * $anni_servizio è escluso intenzionalmente perché private.
     */
    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'reparto' => $this->reparto,
        ]);
    }
}
