<?php
// utilisateurs_bd.php :
// renvoie tous les utilisateurs (ceux qui se sont déjà connectés) avec leur rôle admin

require '../verifier_admin.php';

$sql = "SELECT id_sso, est_admin,
               to_char(date_inscription AT TIME ZONE 'Europe/Brussels', 'DD/MM/YYYY') AS date_inscription
        FROM scientifique.utilisateur
        ORDER BY est_admin DESC, id_sso";
$requete = $base->prepare($sql);
$requete->execute();

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>
