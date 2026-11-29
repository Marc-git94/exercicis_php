<?php
session_start();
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
            <?php foreach (array_keys($clients[0]) as $camp): ?>
                <th><?= etiqueta($camp) ?></th>
            <?php endforeach; ?>
        </tr>
        <?php foreach ($clients as $client): ?>
            <tr>
                <?php foreach ($client as $valor): ?>
                    <td><?= htmlspecialchars((string)$valor) ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>

    <a class="tornar" href="<?= PAG_FORMULARI ?>">Registrar un altre client</a>
    <a class="tornar" href="privat.php">Àrea privada</a>

<?php endif; ?>

<?php
require 'footer.php';
