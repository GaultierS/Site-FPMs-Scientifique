<?php
// reservations_bd.php :
// renvoie les réservations du local (?type=local) ou de l'imprimante (?type=imprimante) en json
// On va check si faut mettre des flags a jours en meme temps

require '../verifier_admin.php';

// comme confirmer_reservation.php
// + le flag de l'utilisateur qui va avec
if (($_GET['type'] ?? '') == 'imprimante') {
    $colonne = 'id_imprimante';
    $flag = 'a_deja_loue_imprimante';
} else {
    $colonne = 'id_local';
    $flag = 'a_deja_reserve_local';
}

// d'abord on met le flag à true pour ceux dont une réservation acceptée est finie
$sql = "UPDATE scientifique.utilisateur SET $flag = true
        WHERE id_sso IN (SELECT id_sso FROM scientifique.reservation
                         WHERE $colonne IS NOT NULL AND statut = 'acceptee' AND fin < now())";
$requete = $base->prepare($sql);
$requete->execute();

// la personne n'a encore jamais fini de réservation (flag à false)
$sql = "SELECT r.id_reservation, r.id_sso, r.groupe, r.commentaire, r.statut,
               to_char(r.debut AT TIME ZONE 'Europe/Brussels', 'DD/MM/YYYY HH24:MI') AS debut,
               to_char(r.fin AT TIME ZONE 'Europe/Brussels', 'HH24:MI') AS fin,
               NOT u.$flag AS premiere
        FROM scientifique.reservation r
        JOIN scientifique.utilisateur u ON u.id_sso = r.id_sso
        WHERE r.$colonne IS NOT NULL
        ORDER BY r.debut";
$requete = $base->prepare($sql);
$requete->execute();

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>
