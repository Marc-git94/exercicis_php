<?php

require_once 'Client.php';

echo '<pre>';

$aina = new Client('Aina', 'Puig Serra', 'aina@exemple.cat');
var_dump($aina);

$marc = new Client('Marc', 'Soler', 'marc@exemple.cat');
var_dump($marc);

echo $aina->getNom() . ' / ' . $aina->getCorreu() . "\n";
echo $aina->nomComplet() . "\n";
echo $aina->inicials() . "\n";
var_dump($marc->teTelefon());

print_r($aina->toArray());

$fila = ['nom' => 'Laia', 'cognoms' => 'Vidal',
         'correu' => 'laia@exemple.cat'];
$laia = Client::desDeArray($fila);
echo $laia->nomComplet() . ' (' . $laia->inicials() . ')' . "\n";

echo '</pre>';
