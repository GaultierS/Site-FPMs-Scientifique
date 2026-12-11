<?php
// ajouter_imprimante.php :
// l'admin ajoute une imprimante

require '../verifier_admin.php';

// une case à cocher n'est envoyée que si elle est cochée
$ams = isset($_POST['ams']) ? 'true' : 'false'; // vrai si envoyé sinon faux

$sql = "INSERT INTO scientifique.imprimante (modele, ams) VALUES (:modele, :ams)";
$requete = $base->prepare($sql);
$requete->execute(['modele' => $_POST['modele'], 'ams' => $ams]);

header('Location: /gestion/ressources?ok=1');
?>
