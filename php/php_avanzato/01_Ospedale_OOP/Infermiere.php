<?php
/**
 * File: Infermiere.php
 * Rappresenta un infermiere. Estende Persona per ereditare $nome e $cognome.
 */
require_once __DIR__ . '/Persona.php';

class Infermiere extends Persona
{
    // Proprietà pubbliche richieste
    public string $reparto;
    public string $turno;

    // Proprietà privata: NON verrà restituita da toArray()
    private int $anni_servizio;

    public function __construct(
        string $nome,
        string $cognome,
        string $reparto,
        string $turno,
        int $anni_servizio
    ) {
        parent::__construct($nome, $cognome);
        $this->reparto = $reparto;
        $this->turno = $turno;
        $this->anni_servizio = $anni_servizio;
    }

    /**
     * Getter per accedere in sola lettura alla proprietà privata $anni_servizio.
     */
    public function getAnniServizio(): int
    {
        return $this->anni_servizio;
    }

    /**
     * Punto 2: override di getPresentazione().
     * Formato: "nome cognome impiegato in reparto di turno"
     * Esempio: "Dipti Gutierrez impiegato in pronto soccorso di mattina"
     */
    public function getPresentazione(): string
    {
        return parent::getPresentazione() . " impiegato in {$this->reparto} di {$this->turno}";
    }

    /**
     * Punto 3: riutilizza parent::toArray() e aggiunge solo proprietà pubbliche.
     * Esempio di output:
     * ['nome' => "Dipti", 'cognome' => "Gutierrez", 'reparto' => "pronto soccorso", 'turno' => "mattina"]
     */
    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'reparto' => $this->reparto,
            'turno' => $this->turno,
        ]);
    }
}
