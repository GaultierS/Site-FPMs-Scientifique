<?php
session_start();
session_destroy();

// date dans le passé = le navigateur supprime le cookie
setcookie('id_sso', '', time() - 3600, '/');

header('Location: http://localhost:4321/');
exit;
?>
