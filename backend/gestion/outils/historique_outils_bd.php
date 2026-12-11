<?php
// historique_outils_bd.php :
// renvoie toutes les entrées et sorties d'outils en json

require '../verifier_admin.php';

$sql = "SELECT to_char(v.date_variation AT TIME ZONE 'Europe/Brussels', 'DD/MM/YYYY HH24:MI') AS date,
               o.nom, v.id_sso, v.quantite, v.motif
        FROM scientifique.variation_stock_outil v
        JOIN scientifique.outil o ON o.id_outil = v.id_outil
        ORDER BY v.date_variation DESC";
$requete = $base->prepare($sql);
$requete->execute();

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>
