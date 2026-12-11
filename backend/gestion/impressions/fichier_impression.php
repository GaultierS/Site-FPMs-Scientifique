<?php
// fichier_impression.php :
// télécharge le fichier 3D d'une demande (même principe que emprunt/photo.php)

require '../verifier_admin.php';

$id_impression = $_GET['id_impression'];

$sql = "SELECT nom_fichier, fichier FROM scientifique.impression WHERE id_impression = :id_impression";
$requete = $base->prepare($sql);
$requete->execute(['id_impression' => $id_impression]);
$impression = $requete->fetch(PDO::FETCH_ASSOC);

// attachment : le navigateur télécharge le fichier avec son nom au lieu de l'afficher
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $impression['nom_fichier'] . '"');
echo stream_get_contents($impression['fichier']);
?>
