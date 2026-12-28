<?php
/**
 * File: Visita.php
 * Punto 4: rappresenta una visita a un singolo Paziente.
 */
require_once __DIR__ . '/Impegno.php';
require_once __DIR__ . '/Paziente.php';

class Visita extends Impegno
{
    public Paziente $paziente;

    public function __construct(string $data, string $luogo, string $descrizione, Paziente $paziente)
    {
        parent::__construct($data, $luogo, $descrizione);
        $this->paziente = $paziente;
    }

    public function getTipo(): string
    {
        return 'Visita';
    }

    public function getDescrizionePartecipanti(): string
    {
        return $this->paziente->getPresentazione();
    }
}
