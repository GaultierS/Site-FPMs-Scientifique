<?php
// login.php
// Se connecter avec un idSSO

session_start();
require '../connexion.php';

// faux SSO : les comptes de test (identifiant => mot de passe)
$comptes = [
    'user1'    => 'user1',
    'user2'    => 'user2',
    'user3'    => 'user3',
    'user4'    => 'user4',
    'user5'    => 'user5',
    'user6'    => 'user6',
    'gaultier' => 'iguser',
    'elisa'    => 'iguser',
    'hugo'     => 'iguser',
    'raphael'  => 'iguser',
    'antonin'  => 'admin',
    'romain'   => 'admin',
    'baptiste' => 'admin',
    'admin'    => 'igadmin'
];

// Lecture du formulaire de la page de connexion
$identifiant  = $_POST['identifiant'];
$mot_de_passe = $_POST['mot_de_passe'];

// vérification du mot de passe
if (!isset($comptes[$identifiant]) || $comptes[$identifiant] != $mot_de_passe) {
    header('Location: /connexion?erreur=1');
    exit;
}

// la connexion est bonne donc on conserve l'id_sso
$id_sso = $identifiant;

// première connexion = ajout dans la table
$sql = "SELECT COUNT(*) FROM scientifique.utilisateur WHERE id_sso = :id_sso"; // Savoir si l'utialisateur existe déjà
$requete = $base->prepare($sql);
$requete->execute(['id_sso' => $id_sso]);

if ($requete->fetchColumn() == 0) { // Si count = 0 -> nouvel utilisateur
    $sql = "INSERT INTO scientifique.utilisateur (id_sso) VALUES (:id_sso)";
    $requete = $base->prepare($sql);
    $requete->execute(['id_sso' => $id_sso]);
}

// check si admin
$sql = "SELECT est_admin FROM scientifique.utilisateur WHERE id_sso = :id_sso";
$requete = $base->prepare($sql);
$requete->execute(['id_sso' => $id_sso]);
$est_admin = $requete->fetchColumn();

// on retient qui est connecté
$_SESSION['id_sso'] = $id_sso;        // Pour le PHP      : id_sso gardé dans la session, côté serveur
setcookie('id_sso', $id_sso, 0, '/'); // pour le frontend : le navigateur garde l'id_sso dans un cookie
if ($est_admin) {
    setcookie('est_admin', '1', 0, '/'); // affiche le lien Admin
}

header('Location: /');
?>