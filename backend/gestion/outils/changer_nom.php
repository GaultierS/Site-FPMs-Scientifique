<?php
// changer_nom.php :
// l'admin renomme un outil

require '../verifier_admin.php';

// formulaire
$id_outil = $_POST['id_outil'];
$nom = $_POST['nom'];

try {
    // un nom déjà pris est refusé par la table (UNIQUE)
    $sql = "UPDATE scientifique.outil SET nom = :nom WHERE id_outil = :id_outil";
    $requete = $base->prepare($sql);
    $requete->execute(['nom' => $nom, 'id_outil' => $id_outil]);

    header('Location: /gestion/outils/modifier?id=' . $id_outil . '&ok=1');
}
catch (Exception $e) {
    header('Location: /gestion/outils/modifier?id=' . $id_outil . '&erreur=1');
}
?>
