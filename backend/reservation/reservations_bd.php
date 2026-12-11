<?php
// reservations_bd.php :
// renvoie les réservations du local (?type=local) ou de l'imprimante (?type=imprimante) en json, pour le calendrier

require '../connexion.php';

// comme confirmer_reservation.php : le type choisit la colonne
if (($_GET['type'] ?? '') == 'imprimante') {
    $colonne = 'id_imprimante';
} else {
    $colonne = 'id_local';
}

// dates au format 2026-12-08T09:00:00Z, que le JavaScript sait lire
// les réservations refusées ne prennent pas de place, on ne les envoie pas
$sql = "SELECT to_char(debut AT TIME ZONE 'UTC', 'YYYY-MM-DD\"T\"HH24:MI:SS\"Z\"') AS debut,
               to_char(fin AT TIME ZONE 'UTC', 'YYYY-MM-DD\"T\"HH24:MI:SS\"Z\"') AS fin,
               id_sso,
               groupe,
               statut
        FROM scientifique.reservation
        WHERE $colonne IS NOT NULL AND statut <> 'refusee'";
$requete = $base->prepare($sql);
$requete->execute();

$reservations = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($reservations);
?>
