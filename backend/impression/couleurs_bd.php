<?php
// couleurs_bd.php :
// renvoie les couleurs de filament proposées en json

require '../connexion.php';

$sql = "SELECT nom FROM scientifique.couleur ORDER BY nom";
$requete = $base->prepare($sql);
$requete->execute();

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>
