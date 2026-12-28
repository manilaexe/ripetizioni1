<?php
/**
 * File: Persona.php
 * Classe base che rappresenta una persona generica.
 * Tutte le altre figure dell'ospedale (Medico, Paziente, Infermiere)
 * ereditano da questa classe per riutilizzare proprietà e metodi comuni.
 */
class Persona
{
    // Proprietà pubbliche richieste dalla consegna
    public string $nome;
    public string $cognome;

    /**
     * Costruttore: inizializza nome e cognome dell'oggetto.
     * Usare il costruttore evita di dimenticare di impostare le proprietà.
     */
    public function __construct(string $nome, string $cognome)
    {
        $this->nome = $nome;
        $this->cognome = $cognome;
    }

    /**
     * Punto 2: restituisce la presentazione "nome cognome"
     * Esempio: "Mario Rossi"
     */
    public function getPresentazione(): string
    {
        return "{$this->nome} {$this->cognome}";
    }

    /**
     * Punto 3: converte le proprietà PUBBLICHE in array associativo.
     * Le sottoclassi richiameranno parent::toArray() per riutilizzare questo codice.
     */
    public function toArray(): array
    {
        return [
            'nome' => $this->nome,
            'cognome' => $this->cognome,
        ];
    }
}
