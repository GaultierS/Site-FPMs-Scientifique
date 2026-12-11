<?php
// supprimer_couleur.php :
// l'admin supprime une couleur

require '../verifier_admin.php';

$sql = "DELETE FROM scientifique.couleur WHERE nom = :nom";
$requete = $base->prepare($sql);
$requete->execute(['nom' => $_POST['nom']]);

header('Location: /gestion/impressions');
?>
