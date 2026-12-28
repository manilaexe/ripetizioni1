<?php
/**
 * File: Paziente.php
 * Rappresenta un paziente. Estende Persona per ereditare $nome e $cognome.
 */
require_once __DIR__ . '/Persona.php';

class Paziente extends Persona
{
    // Proprietà pubbliche richieste dalla consegna.
    // Nota: in PHP gli identificatori UTF-8 come $gravità sono sintatticamente validi
    // e rispettano alla lettera il testo della consegna. In progetti reali si preferisce
    // spesso evitare accenti nei nomi di variabili/proprietà ($gravita) per comodità.
    public string $gravità;
    public string $diagnosi;

    public function __construct(string $nome, string $cognome, string $gravità, string $diagnosi)
    {
        parent::__construct($nome, $cognome);
        $this->gravità = $gravità;
        $this->diagnosi = $diagnosi;
    }

    /**
     * Punto 2: override di getPresentazione().
     * Formato: "Sig. nome cognome con diagnosi"
     * Esempio: "Sig. Mattia Falcone con lieve frattura al setto nasale"
     */
    public function getPresentazione(): string
    {
        return "Sig. " . parent::getPresentazione() . " con {$this->diagnosi}";
    }

    /**
     * Punto 3: riutilizza parent::toArray() e aggiunge le proprietà pubbliche specifiche.
     */
    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'gravità' => $this->gravità,
            'diagnosi' => $this->diagnosi,
        ]);
    }
}
