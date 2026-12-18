<?php

const BOTIGA_NOM    = 'BitBazar';
const BOTIGA_LEMA   = 'La teva botiga molona';
const BOTIGA_CORREU = 'info@bitbazar.cat';

const MIN_USUARI = 4;
const MIN_CLAU   = 6;

const FULL_ESTILS   = 'estils.css';
const PAG_FORMULARI = 'registre.php';

const USUARIS = [
    'aina' => [
        'nom'  => 'Aina Puig',
        'hash' => '$2y$10$BgP99T1dCnweZDlD.x2I0ujUV2khtk6ST4SKRjG9THcryYkdeFa3a', // aina123
    ],
    'marc' => [
        'nom'  => 'Marc Soler',
        'hash' => '$2y$10$cgSkkPOSG3HqRryJBZypceXYSK37HV92nnK4r82KVjB/PhqJFpahW', // marc456
    ],
];

const CARPETA_DADES = 'dades';
const FITXER_CSV    = 'dades/clients.csv';
const FITXER_JSON   = 'dades/clients.json';

/* Quin format es fa servir per desar: 'csv' o 'json' */
const FORMAT_DADES  = 'csv';
