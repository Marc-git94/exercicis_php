<?php

require_once 'Client.php';
/**
 * Recull un camp de text del formulari ja net d'espais.
 *
 * @param string $camp    Nom del camp (l'atribut name del formulari)
 * @param string $defecte Valor si el camp no ha arribat
 * @return string         El valor net
 */
function camp(string $camp, string $defecte = ''): string
{
    return trim($_POST[$camp] ?? $defecte);
}

/**
 * Converteix la clau de l'array en una etiqueta llegible.
 *
 * @param string $clau Clau de l'array ('cp', 'naixement'...)
 * @return string      Etiqueta per mostrar a la taula
 */
function etiqueta(string $clau): string
{
    $noms = [
        'nom'        => 'Nom',
        'cognoms'    => 'Cognoms',
        'naixement'  => 'Data de naixement',
        'telefon'    => 'Telèfon',
        'correu'     => 'Correu electrònic',
        'usuari'     => 'Nom d\'usuari',
        'carrer'     => 'Carrer i número',
        'poblacio'   => 'Població',
        'cp'         => 'Codi postal',
        'tipus'      => 'Tipus de client',
        'origen'     => 'Com ens has conegut',
        'butlleti'   => 'Ofertes',
        'condicions' => 'Condicions',
    ];
    return $noms[$clau] ?? ucfirst($clau);
}

/**
 * Comprova un usuari i una contrasenya contra la llista d'usuaris.
 *
 * @param string $usuari Nom d'usuari escrit al formulari
 * @param string $clau   Contrasenya escrita al formulari
 * @return array|null    Dades de l'usuari, o null si no són correctes
 */
function comprovaCredencials(string $usuari, string $clau): ?array
{
    if (!isset(USUARIS[$usuari])) {
        return null;
    }

    if (!password_verify($clau, USUARIS[$usuari]['hash'])) {
        return null;
    }

    return USUARIS[$usuari];
}

/**
 * Afegeix un client al fitxer CSV.
 *
 * @param array $client Array associatiu amb les dades del client
 * @return bool         true si s'ha pogut desar
 */
function desaClientCsv(array $client): bool
{
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    $esNou = !file_exists(FITXER_CSV);
    $fitxer = fopen(FITXER_CSV, 'a');

    if ($fitxer === false) {
        return false;
    }

    // La fila de capçaleres només la primera vegada
    if ($esNou) {
        fputcsv($fitxer, array_keys($client));
    }

    fputcsv($fitxer, array_values($client));
    fclose($fitxer);

    return true;
}

/**
 * Llegeix tots els clients del fitxer CSV.
 *
 * @return array Array d'arrays associatius
 */
function llegeixClientsCsv(): array
{
    if (!file_exists(FITXER_CSV)) {
        return [];
    }

    $fitxer = fopen(FITXER_CSV, 'r');
    if ($fitxer === false) {
        return [];
    }

    $capcaleres = fgetcsv($fitxer);   // la primera línia
    if ($capcaleres === false) {
        fclose($fitxer);
        return [];
    }

    $clients = [];
    while (($fila = fgetcsv($fitxer)) !== false) {
        // Ignorar línies buides o amb nombre de columnes diferent
        if (count($fila) !== count($capcaleres)) {
            continue;
        }
        $clients[] = array_combine($capcaleres, $fila);
    }

    fclose($fitxer);
    return $clients;
}

/**
 * Llegeix tots els clients del fitxer JSON.
 *
 * @return array Array d'arrays associatius
 */
function llegeixClientsJson(): array
{
    if (!file_exists(FITXER_JSON)) {
        return [];
    }

    $text = file_get_contents(FITXER_JSON);
    // El true fa que torni arrays associatius i no objectes
    $clients = json_decode($text, true);

    // Si el fitxer està malmès, json_decode torna null
    if (!is_array($clients)) {
        return [];
    }

    return $clients;
}

/**
 * Afegeix un client al fitxer JSON (llegeix tot, afegeix, reescriu tot).
 *
 * @param array $client Array associatiu amb les dades del client
 * @return bool         true si s'ha pogut desar
 */
function desaClientJson(array $client): bool
{
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    // 1. llegir-ho tot
    $clients = llegeixClientsJson();

    // 2. afegir-hi el nou
    $clients[] = $client;

    // 3. reescriure-ho tot
    $text = json_encode($clients, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    return file_put_contents(FITXER_JSON, $text) !== false;
}

/**
 * Desa un client en el format triat a config.php (FORMAT_DADES).
 * L'objecte es converteix en array just abans d'anar al fitxer.
 *
 * @param Client $client Objecte Client
 * @return bool
 */
function desaClient(Client $client): bool
{
    // L'objecte es converteix en array just abans d'anar al fitxer
    $dades = $client->toArray();

    if (FORMAT_DADES === 'json') {
        return desaClientJson($dades);
    }
    return desaClientCsv($dades);
}

/**
 * Llegeix tots els clients en el format triat a config.php (FORMAT_DADES).
 *
 * @return Client[] Llista d'objectes Client
 */
function llegeixClients(): array
{
    if (FORMAT_DADES === 'json') {
        $files = llegeixClientsJson();
    } else {
        $files = llegeixClientsCsv();
    }

    $clients = [];
    foreach ($files as $fila) {
        $clients[] = Client::desDeArray($fila);
    }
    return $clients;
}
