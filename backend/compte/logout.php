<?php
// logout.php
// Suppression du cookie et de la session côté serveur

session_start();

session_destroy();
setcookie('id_sso', '', time() - 3600, '/');
setcookie('est_admin', '', time() - 3600, '/');

header('Location: /');
?>