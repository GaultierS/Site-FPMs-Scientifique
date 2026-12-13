<?php
if (!isset($_SESSION['id_sso'])) {
    setcookie('id_sso', '', time() - 3600, '/');
    setcookie('est_admin', '', time() - 3600, '/');
    header('Location: /connexion'); // le formulaire de connexion s'affiche
    exit;
}
?>
