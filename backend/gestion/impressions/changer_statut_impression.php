<?php
// changer_statut_impression.php :
// l'admin change le statut d'une impression (en_cours, terminee, refusee)
// quand elle est terminée, il entre le poids et la durée

require '../verifier_admin.php';

$id_impression = $_POST['id_impression'];
$statut = $_POST['statut'];
$poids_g = $_POST['poids_g'] ?? null;     // seulement envoyés par le bouton Terminée
$duree_min = $_POST['duree_min'] ?? null;

try {
    // un seul update -> pas de transaction (comme changer_statut_reservation.php)
    $sql = "UPDATE scientifique.impression
            SET statut = :statut, poids_g = :poids_g, duree_min = :duree_min
            WHERE id_impression = :id_impression";
    $requete = $base->prepare($sql);
    $requete->execute(['statut' => $statut, 'poids_g' => $poids_g,
                       'duree_min' => $duree_min, 'id_impression' => $id_impression]);

    header('Location: /gestion/impressions?ok=1');
}
catch (Exception $e) {
    header('Location: /gestion/impressions?erreur=1');
}
?>
