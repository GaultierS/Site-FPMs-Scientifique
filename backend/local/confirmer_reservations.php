<?php
require '../connexion.php';

// Autorise le site Astro (port 4321) à lire cette réponse
header('Access-Control-Allow-Origin: http://localhost:4321');
header('Content-Type: application/json');

// Dates renvoyées en UTC au format ISO (ex: 2026-12-08T09:00:00Z),
// le format que Calendrier.astro sait lire
$sql = "SELECT id_local,
               NULL AS id_imprimante,
               to_char(debut AT TIME ZONE 'UTC', 'YYYY-MM-DD\"T\"HH24:MI:SS\"Z\"') AS debut,
               to_char(fin   AT TIME ZONE 'UTC', 'YYYY-MM-DD\"T\"HH24:MI:SS\"Z\"') AS fin,
               groupe,
               statut
        FROM scientifique.reservation";
$requete = $base->prepare($sql);
$requete->execute();

// JSON_NUMERIC_CHECK : id_local sort comme le nombre 1, pas comme le texte "1"
echo json_encode($requete->fetchAll(PDO::FETCH_ASSOC), JSON_NUMERIC_CHECK);
?>