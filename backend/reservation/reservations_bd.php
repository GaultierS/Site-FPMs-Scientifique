<?php
// reservations_bd.php :
// Renvoie toutes les réservations (local et imprimante) en json après un select pour les afficher dans le calendrier.

require '../connexion.php';

$sql = "SELECT id_local,
               id_imprimante,
               to_char(debut AT TIME ZONE 'UTC', 'YYYY-MM-DD\"T\"HH24:MI:SS\"Z\"') AS debut, -- convertion des dates au format 2026-12-08T09:00:00Z
               to_char(fin AT TIME ZONE 'UTC', 'YYYY-MM-DD\"T\"HH24:MI:SS\"Z\"') AS fin,     -- pour le calendrier
               id_sso,
               groupe,
               statut
        FROM scientifique.reservation";
$requete = $base->prepare($sql);
$requete->execute();

$reservations = $requete->fetchAll(PDO::FETCH_ASSOC); // tableau champs - valeurs
echo json_encode($reservations);                      // envoyer le tableau json
?>
