<?php
/**
 * File: Impegno.php
 * Punto 4: classe astratta base per rappresentare un impegno generico in agenda.
 * NOTA IMPORTANTE: progettata SENZA modificare Persona, Medico, Paziente, Infermiere.
 */
abstract class Impegno
{
    public string $data;
    public string $luogo;
    public string $descrizione;

    public function __construct(string $data, string $luogo, string $descrizione)
    {
        $this->data = $data;
        $this->luogo = $luogo;
        $this->descrizione = $descrizione;
    }

    /**
     * Restituisce il tipo di impegno ("Visita" o "Riunione").
     * Deve essere implementato da ogni sottoclasse concreta.
     */
    abstract public function getTipo(): string;

    /**
     * Restituisce una stringa leggibile con chi partecipa all'impegno.
     * Consente all'Agenda di stampare la tabella in modo polimorfico.
     */
    abstract public function getDescrizionePartecipanti(): string;
}
