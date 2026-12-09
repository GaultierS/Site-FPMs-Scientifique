<?php
session_start();
require 'connexion.php';

// faux SSO : les comptes de test (identifiant => mot de passe)
$comptes = [
    'gaultier' => 'gaultier',
    'elisa'    => 'elisa',
    'hugo'     => 'hugo',
    'raphael'  => 'raphael',
];

$identifiant  = $_POST['identifiant'];
$mot_de_passe = $_POST['mot_de_passe'];

// mauvais identifiant ou mauvais mot de passe : retour à la page de connexion
if (!isset($comptes[$identifiant]) || $comptes[$identifiant] != $mot_de_passe) {
    header('Location: http://localhost:4321/connexion?erreur=1');
    exit;
}

// à partir d'ici, la connexion est bonne : l'identifiant devient l'id_sso
$id_sso = $identifiant;

// première connexion = nouveau dans la table
$sql = "SELECT COUNT(*) FROM scientifique.utilisateur WHERE id_sso = :id_sso";
$requete = $base->prepare($sql);
$requete->execute(['id_sso' => $id_sso]);
if ($requete->fetchColumn() == 0) {
    $sql = "INSERT INTO scientifique.utilisateur (id_sso) VALUES (:id_sso)";
    $requete = $base->prepare($sql);
    $requete->execute(['id_sso' => $id_sso]);
}

// on retient qui est connecté
$_SESSION['id_sso'] = $id_sso;
setcookie('id_sso', $id_sso, 0, '/');

header('Location: http://localhost:4321/');
exit;
?>