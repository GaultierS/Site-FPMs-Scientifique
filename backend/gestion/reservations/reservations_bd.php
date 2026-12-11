<?php
// reservations_bd.php :
// renvoie les réservations du local (?type=local) ou de l'imprimante (?type=imprimante) en json

require '../verifier_admin.php';

// comme confirmer_reservation.php : le type choisit la colonne
if (($_GET['type'] ?? '') == 'imprimante') {
    $colonne = 'id_imprimante';
} else {
    $colonne = 'id_local';
}

// premiere : true si la personne n'a aucune autre réservation (non refusée) qui commence avant celle-ci
// = son premier passage, peu importe l'ordre dans lequel elle a réservé
$sql = "SELECT r.id_reservation, r.id_sso, r.groupe, r.commentaire, r.statut,
               to_char(r.debut AT TIME ZONE 'Europe/Brussels', 'DD/MM/YYYY HH24:MI') AS debut,
               to_char(r.fin AT TIME ZONE 'Europe/Brussels', 'HH24:MI') AS fin,
               (SELECT COUNT(*) FROM scientifique.reservation r2
                WHERE r2.id_sso = r.id_sso AND r2.statut NOT IN ('refusee', 'indisponible') AND r2.debut < r.debut) = 0 AS premiere
        FROM scientifique.reservation r
        WHERE r.$colonne IS NOT NULL
        ORDER BY r.debut";
$requete = $base->prepare($sql);
$requete->execute();

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>
