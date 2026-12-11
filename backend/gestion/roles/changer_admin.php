<?php
// changer_admin.php :
// donne ou retire le rôle admin (NOT : true devient false et inversement)

require '../verifier_admin.php';

$id_sso = $_POST['id_sso'];

$sql = "UPDATE scientifique.utilisateur SET est_admin = NOT est_admin WHERE id_sso = :id_sso";
$requete = $base->prepare($sql);
$requete->execute(['id_sso' => $id_sso]);

// si c'est soi-même
if ($id_sso == $_SESSION['id_sso']) {
    setcookie('est_admin', '', time() - 3600, '/');
    header('Location: /');
    exit;
}

header('Location: /gestion/roles');
?>
