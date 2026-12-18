<?php
session_start();

// Nom de l'usuari (o anònim)
$usuari = $_SESSION['usuari'] ?? 'anònim';

// Data i hora actual
$data = date('Y-m-d');
$hora = date('H:i:s');

// Afegir una línia al fitxer CSV
$fitxer = 'visites.csv';
$f = fopen($fitxer, 'a');          // mode 'a' = afegeix al final
fputcsv($f, [$data, $hora, $usuari]);
fclose($f);

// Llegir totes les visites per mostrar-les
$visites = [];
if (file_exists($fitxer)) {
    $f = fopen($fitxer, 'r');
    while (($fila = fgetcsv($f)) !== false) {
        $visites[] = $fila;
    }
    fclose($f);
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Registre de visites</title>
    <style>
        table { border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px 12px; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>Registre de visites</h1>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Hora</th>
                <th>Usuari</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($visites as $v): ?>
                <tr>
                    <td><?= htmlspecialchars($v[0]) ?></td>
                    <td><?= htmlspecialchars($v[1]) ?></td>
                    <td><?= htmlspecialchars($v[2]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>