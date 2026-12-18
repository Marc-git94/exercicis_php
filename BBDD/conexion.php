<?php
/**
 * Conexió a la base de dades
 */

// Control de errores de MySQL
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Declaració de constants
const BBDD_SERVER = 'localhost';
const BBDD_USER = 'root';
const BBDD_PASS = '';
const BBDD_NAME = 'pepito';

try {
    // Crearem la connexió a la BBDD
    $conn = new mysqli(BBDD_SERVER, BBDD_USER, BBDD_PASS, BBDD_NAME);
    $conn->set_charset('utf8mb4');

} catch (mysqli_sql_exception $e) {
    // Error en la connexió a la BBDD
    exit('No se ha podido conectar a la BBDD: ' . $e->getMessage());
}
?>