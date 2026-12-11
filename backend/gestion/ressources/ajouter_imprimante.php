<?php
// ajouter_imprimante.php :
// l'admin ajoute une imprimante

require '../verifier_admin.php';

// une case à cocher n'est envoyée que si elle est cochée
$multi_filament = isset($_POST['multi_filament']) ? 'true' : 'false'; // vrai si envoyé sinon faux

$sql = "INSERT INTO scientifique.imprimante (modele, multi_filament) VALUES (:modele, :multi_filament)";
$requete = $base->prepare($sql);
$requete->execute(['modele' => $_POST['modele'], 'multi_filament' => $multi_filament]);

header('Location: /gestion/ressources?ok=1');
?>
