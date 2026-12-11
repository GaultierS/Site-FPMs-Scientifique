<?php
// ressources_bd.php :
// renvoie les locaux et les imprimantes en json

require '../verifier_admin.php';

$sql = "SELECT id_local, nom, code_cadenas FROM scientifique.local ORDER BY nom";
$requete = $base->prepare($sql);
$requete->execute();
$locaux = $requete->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT id_imprimante, modele, multi_filament FROM scientifique.imprimante ORDER BY modele";
$requete = $base->prepare($sql);
$requete->execute();
$imprimantes = $requete->fetchAll(PDO::FETCH_ASSOC);

// deux listes dans un seul json
echo json_encode(['locaux' => $locaux, 'imprimantes' => $imprimantes]);
?>
