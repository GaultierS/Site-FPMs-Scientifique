<?php
// changer_code.php :
// l'admin change le code du cadenas d'un local

require '../verifier_admin.php';

$sql = "UPDATE scientifique.local SET code_cadenas = :code_cadenas WHERE id_local = :id_local";
$requete = $base->prepare($sql);
$requete->execute(['code_cadenas' => $_POST['code_cadenas'], 'id_local' => $_POST['id_local']]);

header('Location: /gestion/ressources?ok=1');
?>
