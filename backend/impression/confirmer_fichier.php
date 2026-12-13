<?php
// confirmer_fichier.php :
// reçoit le fichier 3D et enregistre la demande d'impression avec le fichier dans la bd

session_start(); // récupérer la session en cours
require '../connexion.php';
require '../compte/verifier_connexion.php';

$id_sso = $_SESSION['id_sso'];

// les champs du formulaire
$fichier = $_FILES['fichier'];
$couleur = $_POST['couleur'];
$commentaire = $_POST['commentaire'];

try {
    // le fichier doit être bien arrivé parce qu'il peut etre trop gros
    if ($fichier['error'] != 0) {
        throw new Exception();
    }

    // seulement des fichiers .stl ou .3mf
    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    if ($extension != 'stl' && $extension != '3mf') {
        throw new Exception();
    }

    // on doit lire le contenu du fichier et faire des bindValue pas execute direct
    $contenu = file_get_contents($fichier['tmp_name']);

    // on enregistre la demande avec le fichier
    $sql = "INSERT INTO scientifique.impression (id_sso, nom_fichier, fichier, couleur, commentaire)
            VALUES (:id_sso, :nom_fichier, :fichier, :couleur, :commentaire)";
    $requete = $base->prepare($sql);
    $requete->bindValue('id_sso', $id_sso);
    $requete->bindValue('nom_fichier', $fichier['name']);
    $requete->bindValue('fichier', $contenu, PDO::PARAM_LOB); // PARAM_LOB : ce sont des octets, pas du texte
    $requete->bindValue('couleur', $couleur);
    $requete->bindValue('commentaire', $commentaire);
    $requete->execute();

    header('Location: /impression/fichier?ok=1');
}
// mauvais format ou fichier trop gros
catch (Exception $e) {
    header('Location: /impression/fichier?erreur=1');
}
?>
