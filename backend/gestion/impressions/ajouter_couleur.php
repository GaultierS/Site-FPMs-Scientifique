<?php
// ajouter_couleur.php :
// l'admin ajoute une couleur de filament (la clé primaire refuse les doublons)

require '../verifier_admin.php';

$sql = "INSERT INTO scientifique.couleur (nom) VALUES (:nom)";
$requete = $base->prepare($sql);
$requete->execute(['nom' => $_POST['nom']]);

header('Location: /gestion/impressions');
?>
