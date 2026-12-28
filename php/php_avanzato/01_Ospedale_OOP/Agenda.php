<?php
/**
 * File: Agenda.php
 * Punti 4, 5 e 6: gestisce l'agenda degli impegni di uno specifico Medico.
 * Nessuna modifica è richiesta alle classi Persona, Medico, Paziente, Infermiere.
 */
require_once __DIR__ . '/Medico.php';
require_once __DIR__ . '/Impegno.php';

class Agenda
{
    public Medico $medico;

    /** @var Impegno[] */
    private array $impegni = [];

    public function __construct(Medico $medico)
    {
        $this->medico = $medico;
    }

    /**
     * Aggiunge un impegno (Visita o Riunione) all'agenda del medico.
     */
    public function aggiungiImpegno(Impegno $impegno): void
    {
        $this->impegni[] = $impegno;
    }

    /** @return Impegno[] */
    public function getImpegni(): array
    {
        return $this->impegni;
    }

    /**
     * Punto 5 (e punto 6): genera la tabella HTML riepilogativa con layout:
     * Data | Visita/Riunione | Luogo | Descrizione | Con chi si ha l'impegno
     */
    public function generaTabellaHTML(): string
    {
        $html = '<table>';
        $html .= '<thead><tr>';
        $html .= '<th>Data</th>';
        $html .= '<th>Visita/Riunione</th>';
        $html .= '<th>Luogo</th>';
        $html .= '<th>Descrizione</th>';
        $html .= '<th>Con chi si ha l\'impegno</th>';
        $html .= '</tr></thead><tbody>';

        if (empty($this->impegni)) {
            $html .= '<tr><td colspan="5">Nessun impegno registrato in agenda.</td></tr>';
        } else {
            foreach ($this->impegni as $impegno) {
                $html .= '<tr>';
                $html .= '<td>' . htmlspecialchars($impegno->data) . '</td>';
                $html .= '<td>' . htmlspecialchars($impegno->getTipo()) . '</td>';
                $html .= '<td>' . htmlspecialchars($impegno->luogo) . '</td>';
                $html .= '<td>' . htmlspecialchars($impegno->descrizione) . '</td>';
                $html .= '<td>' . htmlspecialchars($impegno->getDescrizionePartecipanti()) . '</td>';
                $html .= '</tr>';
            }
        }

        $html .= '</tbody></table>';
        return $html;
    }
}
