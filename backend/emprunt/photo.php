<?php
// photo.php :
// renvoie la photo d'un outil pour l'afficher dans une balise img (photo.php?id_outil=3)

require '../connexion.php';

$id_outil = $_GET['id_outil'];

$sql = "SELECT photo FROM scientifique.outil WHERE id_outil = :id_outil";
$requete = $base->prepare($sql);
$requete->execute(['id_outil' => $id_outil]);
$photo = $requete->fetchColumn(); // PDO donne une colonne BYTEA sous forme de flux à lire

header('Content-Type: image/jpeg'); // le navigateur sait que c'est une image
echo stream_get_contents($photo);   // on lit le flux et on envoie les octets
?>
