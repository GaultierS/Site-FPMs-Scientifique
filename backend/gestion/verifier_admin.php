<?php
// verifier_admin.php : 
// arrête le script si la personne connectée n'est pas admin

// Comme d'habitude pour tout utilisateur
session_start();
require '../../connexion.php'; // depuis gestion/<sous-dossier>/ on remonte de deux dossiers
require '../../compte/verifier_connexion.php';

// Mais avec le check admin
$sql = "SELECT est_admin FROM scientifique.utilisateur WHERE id_sso = :id_sso";
$requete = $base->prepare($sql);
$requete->execute(['id_sso' => $_SESSION['id_sso'] ?? '']);

if (!$requete->fetchColumn()) {   // pas trouvé ou false = pas admin
    header('Location: /');        // retour à l'accueil
    exit;
}
?>