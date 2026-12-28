<?php
/**
 * File: index.php
 * Pagina principale protetta dal cookie di login.
 * Contiene:
 * - menu con le 3 voci: LOGOUT, crea cantiere, crea sopralluogo (le ultime 2 solo per capocantiere);
 * - due tabelle separate nella stessa pagina: cantieri aperti e sopralluoghi.
 */
require_once __DIR__ . '/config.php';
richiediLogin($auth);

$isCapocantiere = $auth->isCapocantiere();
$cantieri = $_SESSION['cantieri'];
$sopralluoghi = $_SESSION['sopralluoghi'];
$avviso = '';
if (isset($_GET['salvato'])) {
    $avviso = ($_GET['salvato'] === 'cantiere')
        ? 'Nuovo cantiere inserito correttamente!'
        : 'Nuovo sopralluogo inserito correttamente!';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>5Ain costruzioni fantastiche - Gestionale</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div>
            <strong>5Ain costruzioni fantastiche</strong>
            &nbsp;<span class="badge"><?= htmlspecialchars($auth->getUsername() . ' - ' . $auth->getRuolo()) ?></span>
        </div>
        <div>
            <!-- Menu con le 3 voci richieste -->
            <?php if ($isCapocantiere): ?>
                <a href="crea_cantiere.php">crea cantiere</a>
                <a href="crea_sopralluogo.php">crea sopralluogo</a>
            <?php endif; ?>
            <a href="logout.php" class="logout">LOGOUT</a>
        </div>
    </div>

    <?php if ($avviso !== ''): ?><div class="ok"><?= htmlspecialchars($avviso) ?></div><?php endif; ?>
    <?php if (!$isCapocantiere): ?>
        <div class="card"><em>Profilo operaio: hai accesso in sola lettura alla stampa di cantieri e sopralluoghi.</em></div>
    <?php endif; ?>

    <!-- Tabella 1: Cantieri aperti -->
    <div class="card">
        <h2>Cantieri aperti (<?= count($cantieri) ?>)</h2>
        <table>
            <thead>
                <tr>
                    <th>Capo cantiere</th>
                    <th>Indirizzo</th>
                    <th>Stato avanzamento lavori</th>
                    <th>Cliente</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($cantieri)): ?>
                    <tr><td colspan="4">Nessun cantiere inserito.</td></tr>
                <?php else: ?>
                    <?php foreach ($cantieri as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['capoCantiere']) ?></td>
                            <td><?= htmlspecialchars($c['indirizzo']) ?></td>
                            <td><?= htmlspecialchars($c['statoAvanzamentoLavori']) ?></td>
                            <td><?= htmlspecialchars($c['cliente']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Tabella 2: Sopralluoghi (elenco separato nella stessa pagina!) -->
    <div class="card">
        <h2>Sopralluoghi (<?= count($sopralluoghi) ?>)</h2>
        <table>
            <thead>
                <tr>
                    <th>Nome e cognome incaricato</th>
                    <th>Indirizzo</th>
                    <th>Nome e cognome cliente</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sopralluoghi)): ?>
                    <tr><td colspan="3">Nessun sopralluogo inserito.</td></tr>
                <?php else: ?>
                    <?php foreach ($sopralluoghi as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['nomeCognomeIncaricato']) ?></td>
                            <td><?= htmlspecialchars($s['indirizzo']) ?></td>
                            <td><?= htmlspecialchars($s['nomeCognomeCliente']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
