<?php
// changer_photo.php :
// l'admin met ou remplace la photo d'un outil

require '../verifier_admin.php';

// formulaire
$id_outil = $_POST['id_outil'];
$photo = $_FILES['photo'];

try {
    // pas d'image choisie ou trop grosse
    if ($photo['error'] != 0) {
        throw new Exception();
    }
    $contenu = file_get_contents($photo['tmp_name']);

    $sql = "UPDATE scientifique.outil SET photo = :photo WHERE id_outil = :id_outil";
    $requete = $base->prepare($sql);
    $requete->bindValue('photo', $contenu, PDO::PARAM_LOB);
    $requete->bindValue('id_outil', $id_outil);
    $requete->execute();

    header('Location: /gestion/outils/modifier?id=' . $id_outil . '&ok=1');
}
catch (Exception $e) {
    header('Location: /gestion/outils/modifier?id=' . $id_outil . '&erreur=1');
}
?>
