<?php
// impressions_bd.php :
// toutes les demandes d'impression en json, filtre par statut comme demandes_bd.php

require '../verifier_admin.php';

$statut = $_GET['statut'] ?? '';

// le fichier n'est pas renvoyé ici (trop lourd), il se télécharge avec fichier_impression.php
$sql = "SELECT id_impression, id_sso, nom_fichier, couleur, commentaire, poids_g, duree_min, statut,
               to_char(date_envoi AT TIME ZONE 'Europe/Brussels', 'DD/MM/YYYY HH24:MI') AS date
        FROM scientifique.impression
        WHERE statut LIKE :statut
        ORDER BY date_envoi ASC";
$requete = $base->prepare($sql);
$requete->execute(['statut' => '%' . $statut . '%']);

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>
