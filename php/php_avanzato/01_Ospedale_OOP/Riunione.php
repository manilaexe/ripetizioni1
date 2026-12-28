<?php
/**
 * File: Riunione.php
 * Punti 4 e 6: rappresenta una riunione con uno o più Medici e/o Infermieri.
 *
 * Come evolve dal punto 4 al punto 6:
 * - Nel punto 4 bastava un singolo parametro `Medico $collega`.
 * - Nel punto 6 accettiamo un array `$partecipanti` contenente oggetti Medico o Infermiere
 *   (anche uno solo! Così la stessa classe funziona sia per il punto 4 che per il punto 6).
 */
require_once __DIR__ . '/Impegno.php';
require_once __DIR__ . '/Medico.php';
require_once __DIR__ . '/Infermiere.php';

class Riunione extends Impegno
{
    /** @var array<int, Medico|Infermiere> */
    private array $partecipanti = [];

    /**
     * @param array<int, Medico|Infermiere>|Medico|Infermiere $partecipanti
     * Accetta sia un singolo Medico/Infermiere sia un array di Medici e/o Infermieri.
     */
    public function __construct(string $data, string $luogo, string $descrizione, array|Medico|Infermiere $partecipanti)
    {
        parent::__construct($data, $luogo, $descrizione);

        // Normalizziamo il parametro in un array e verifichiamo ogni elemento
        $lista = is_array($partecipanti) ? $partecipanti : [$partecipanti];
        foreach ($lista as $p) {
            $this->aggiungiPartecipante($p);
        }
    }

    /**
     * Aggiunge un singolo partecipante (Medico o Infermiere) alla riunione.
     * Il type hint union `Medico|Infermiere` garantisce in PHP 8 che non vengano
     * inseriti per errore oggetti non consentiti (es. Paziente o stringhe).
     */
    public function aggiungiPartecipante(Medico|Infermiere $partecipante): void
    {
        $this->partecipanti[] = $partecipante;
    }

    /** @return array<int, Medico|Infermiere> */
    public function getPartecipanti(): array
    {
        return $this->partecipanti;
    }

    public function getTipo(): string
    {
        return 'Riunione';
    }

    /**
     * Restituisce tutti i partecipanti separati da un a capo (o virgola/lista HTML),
     * riutilizzando il metodo getPresentazione() di ciascun oggetto.
     */
    public function getDescrizionePartecipanti(): string
    {
        $nomi = [];
        foreach ($this->partecipanti as $partecipante) {
            $etichetta = ($partecipante instanceof Infermiere) ? 'Inf. ' : '';
            $nomi[] = $etichetta . $partecipante->getPresentazione();
        }
        return implode('; ', $nomi);
    }
}
