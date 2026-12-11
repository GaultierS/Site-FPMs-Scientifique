<?php
// reservations_bd.php :
// renvoie les réservations du local et de l'imprimante en json (à venir, ou toutes avec ?vue=toutes)

require 'verifier_admin.php';

$vue = $_GET['vue'] ?? '';

// premiere est un flag true si la personne n'avait jamais réservé avant
$sql = "SELECT r.id_reservation, r.id_sso, r.groupe, r.commentaire, r.statut,
               to_char(r.debut AT TIME ZONE 'Europe/Brussels', 'DD/MM/YYYY HH24:MI') AS debut,
               to_char(r.fin AT TIME ZONE 'Europe/Brussels', 'HH24:MI') AS fin,
               COALESCE(l.nom, i.modele) AS ressource,
               (SELECT COUNT(*) FROM scientifique.reservation r2
                WHERE r2.id_sso = r.id_sso AND r2.debut < r.debut) = 0 AS premiere
        FROM scientifique.reservation r
        LEFT JOIN scientifique.local l ON l.id_local = r.id_local
        LEFT JOIN scientifique.imprimante i ON i.id_imprimante = r.id_imprimante";

// par défaut seulement celles qui ne sont pas encore finies
if ($vue != 'toutes') {
    $sql = $sql . " WHERE r.fin >= now()";
}

$sql = $sql . " ORDER BY r.debut";

$requete = $base->prepare($sql);
$requete->execute();

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>
