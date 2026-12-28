<?php
/**
 * File: Ospedale.php
 * Pagina principale che testa in sequenza tutti i punti dell'esercitazione (1 -> 6).
 */
require_once __DIR__ . '/Persona.php';
require_once __DIR__ . '/Medico.php';
require_once __DIR__ . '/Paziente.php';
require_once __DIR__ . '/Infermiere.php';
require_once __DIR__ . '/Impegno.php';
require_once __DIR__ . '/Visita.php';
require_once __DIR__ . '/Riunione.php';
require_once __DIR__ . '/Agenda.php';

// =========================================================================
// PUNTO 1: Creazione di 2 persone, 2 medici, 2 pazienti, 2 infermieri
// =========================================================================
$persona1 = new Persona('Mario', 'Rossi');
$persona2 = new Persona('Lucia', 'Bianchi');

$medico1 = new Medico('Franco', 'Franchi', 'chirurgia', 15);
$medico2 = new Medico('Elena', 'Verdi', 'cardiologia', 9);

$paziente1 = new Paziente('Mattia', 'Falcone', 'bassa', 'lieve frattura al setto nasale');
$paziente2 = new Paziente('Chiara', 'Neri', 'alta', 'aritmia cardiaca in osservazione');

$infermiere1 = new Infermiere('Dipti', 'Gutierrez', 'pronto soccorso', 'mattina', 6);
$infermiere2 = new Infermiere('Marco', 'Esposito', 'chirurgia', 'notte', 12);

// Raccogliamo tutti gli oggetti in un array per iterarli comodamente nei punti 2 e 3
$tutti = [$persona1, $persona2, $medico1, $medico2, $paziente1, $paziente2, $infermiere1, $infermiere2];

// =========================================================================
// PUNTO 4 e PUNTO 6: Creazione agenda per il Dott. Franco Franchi
// =========================================================================
$agendaFranchi = new Agenda($medico1);

// Impegno 1: Visita a un paziente
$visita1 = new Visita(
    '2026-03-10 09:30',
    'Ambulatorio 2 - Chirurgia',
    'Controllo post-riduzione frattura',
    $paziente1
);

// Impegno 2: Riunione con un singolo altro medico (compatibile con il punto 4)
$riunioneSingola = new Riunione(
    '2026-03-10 11:00',
    'Sala Riunioni A',
    'Consulto pre-operatorio',
    $medico2
);

// Impegno 3 (Punto 6): Riunione con più medici e infermieri insieme
$riunioneMulti = new Riunione(
    '2026-03-11 14:00',
    'Sala Conferenze Piano 1',
    'Coordinamento turni e casi urgenti',
    [$medico2, $infermiere1, $infermiere2]
);

$agendaFranchi->aggiungiImpegno($visita1);
$agendaFranchi->aggiungiImpegno($riunioneSingola);
$agendaFranchi->aggiungiImpegno($riunioneMulti);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ospedale - Esercitazione OOP in PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f5f7fa; color: #1e293b; }
        h1, h2 { color: #0f3a5d; }
        .card { background: #fff; padding: 16px 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background: #1e4b73; color: #fff; }
        tr:nth-child(even) td { background: #f8fafc; }
        pre { background: #f1f5f9; padding: 10px; border-left: 4px solid #1e4b73; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Gestione Ospedale - Test OOP</h1>

    <!-- PUNTO 2: Presentazione HTML degli oggetti -->
    <div class="card">
        <h2>Punto 2 - Presentazione degli oggetti (getPresentazione)</h2>
        <table>
            <thead>
                <tr><th>Classe</th><th>Presentazione</th></tr>
            </thead>
            <tbody>
                <?php foreach ($tutti as $oggetto): ?>
                    <tr>
                        <td><?= htmlspecialchars(get_class($oggetto)) ?></td>
                        <td><?= htmlspecialchars($oggetto->getPresentazione()) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- PUNTO 3: Contenuto degli array associativi generati da toArray() -->
    <div class="card">
        <h2>Punto 3 - Esportazione proprietà pubbliche (toArray)</h2>
        <p><em>Nota: la proprietà privata <code>$anni_servizio</code> di Medico e Infermiere non compare nell'array.</em></p>
        <?php foreach ($tutti as $oggetto): ?>
            <strong><?= htmlspecialchars(get_class($oggetto)) ?> (<?= htmlspecialchars($oggetto->nome . ' ' . $oggetto->cognome) ?>):</strong>
            <pre><?= htmlspecialchars(print_r($oggetto->toArray(), true)) ?></pre>
        <?php endforeach; ?>
    </div>

    <!-- PUNTI 4, 5 e 6: Tabella riepilogativa dell'agenda -->
    <div class="card">
        <h2>Punti 4, 5 e 6 - Agenda di <?= htmlspecialchars($agendaFranchi->medico->getPresentazione()) ?></h2>
        <?= $agendaFranchi->generaTabellaHTML() ?>
    </div>
</body>
</html>
