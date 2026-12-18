<?php
require_once 'config.php';
require_once 'funcions.php';

$titolPagina = 'Ofertes especials';

require 'header.php';
?>

<main>
    <h1><?= $titolPagina ?></h1>

    <ul>
        <li>Teclat mecànic RGB – 45 €</li>
        <li>Monitor 27" 144Hz – 189 €</li>
        <li>Auriculars sense fils – 59 €</li>
    </ul>
</main>

<?php
require 'footer.php';