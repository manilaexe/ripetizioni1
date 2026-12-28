<?php
/**
 * File: Articolo.php
 * Punti 3a e 4: descrive la classe Articolo.
 * Nel punto 3a aveva: $codice, $nome, $numeroArmadio, $numeroStanza.
 * Nel punto 4 è stato aggiunto l'attributo $categoria ("elettronica", "casalinghi", "altro").
 */
class Articolo
{
    public string $codice;
    public string $nome;
    public int $numeroArmadio;
    public int $numeroStanza;
    public string $categoria; // Aggiunto nel punto 4

    public function __construct(
        string $codice,
        string $nome,
        int $numeroArmadio,
        int $numeroStanza,
        string $categoria = 'altro'
    ) {
        $this->codice = $codice;
        $this->nome = $nome;
        $this->numeroArmadio = $numeroArmadio;
        $this->numeroStanza = $numeroStanza;
        $this->categoria = $categoria;
    }

    /**
     * Punto 3a (+ punto 4): restituisce la descrizione HTML dell'articolo
     * come riga di tabella <tr>...</tr>, con escaping contro XSS.
     */
    public function toHTMLRow(): string
    {
        return '<tr>'
            . '<td>' . htmlspecialchars($this->codice) . '</td>'
            . '<td>' . htmlspecialchars($this->nome) . '</td>'
            . '<td>' . htmlspecialchars($this->categoria) . '</td>'
            . '<td>' . htmlspecialchars((string)$this->numeroArmadio) . '</td>'
            . '<td>' . htmlspecialchars((string)$this->numeroStanza) . '</td>'
            . '</tr>';
    }

    /**
     * Punto 5: converte l'articolo in array associativo pronto per json_encode().
     */
    public function toArray(): array
    {
        return [
            'codice' => $this->codice,
            'nome' => $this->nome,
            'categoria' => $this->categoria,
            'numeroArmadio' => $this->numeroArmadio,
            'numeroStanza' => $this->numeroStanza,
        ];
    }
}
