<?php
// historique_outils_bd.php :
// renvoie toutes les entrées et sorties d'outils en json

require '../verifier_admin.php';

$sql = "SELECT to_char(m.date_mouvement AT TIME ZONE 'Europe/Brussels', 'DD/MM/YYYY HH24:MI') AS date,
               o.nom, m.id_sso, m.quantite, m.motif
        FROM scientifique.mouvement_outil m
        JOIN scientifique.outil o ON o.id_outil = m.id_outil
        ORDER BY m.date_mouvement DESC";
$requete = $base->prepare($sql);
$requete->execute();

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>
