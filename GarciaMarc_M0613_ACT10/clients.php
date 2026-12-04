<?php
session_start();
require_once 'Client.php';
require_once 'config.php';
require_once 'funcions.php';

// Porter: només qui ha iniciat sessió
if (!isset($_SESSION['usuari'])) {
    header('Location: login.php');
    exit;
}

$clients = llegeixClients();
$titolPagina = 'Clients registrats';
require 'header.php';
?>

<h2>Clients registrats</h2>
<p>Format de dades: <strong><?= htmlspecialchars(FORMAT_DADES) ?></strong></p>

<?php if (count($clients) === 0): ?>

    <p>Encara no hi ha cap client registrat.</p>
    <a class="tornar" href="<?= PAG_FORMULARI ?>">Anar al formulari de registre</a>

<?php else: ?>

    <p>Hi ha <strong><?= count($clients) ?></strong> client(s) desat(s).</p>

    <table>
        <tr>
            <th>Inicials</th>
            <th>Nom complet</th>
            <th>Correu</th>
            <th>Poblacio</th>
        </tr>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= htmlspecialchars($client->inicials()) ?></td>
                <td><?= htmlspecialchars($client->nomComplet()) ?></td>
                <td><?= htmlspecialchars($client->getCorreu()) ?></td>
                <td><?= htmlspecialchars($client->getPoblacio()) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <a class="tornar" href="<?= PAG_FORMULARI ?>">Registrar un altre client</a>
    <a class="tornar" href="privat.php">Àrea privada</a>

<?php endif; ?>

<?php
require 'footer.php';
