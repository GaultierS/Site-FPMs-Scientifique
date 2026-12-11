<?php
// ajouter_outil.php :
// l'admin ajoute un nouvel outil avec son stock et sa photo (facultative)

require '../verifier_admin.php';

// formulaire
$nom = $_POST['nom'];
$quantite = $_POST['quantite'];
$photo = $_FILES['photo'];

// deux écritures outil + historique donc transaction
try {
    $base->beginTransaction();

    // pas de photo envoyée = null
    $contenu = null;
    if ($photo['error'] == 0) {
        $contenu = file_get_contents($photo['tmp_name']);
    }
    else if ($photo['error'] != 4) { // 4 = aucun fichier choisi, sinon l'image n'est pas arrivée (trop grosse)
        throw new Exception();
    }

    // bindValue pour la photo en octets, comme pour les fichiers 3D
    $sql = "INSERT INTO scientifique.outil (nom, quantite_disponible, photo) VALUES (:nom, :quantite, :photo)";
    $requete = $base->prepare($sql);
    $requete->bindValue('nom', $nom);
    $requete->bindValue('quantite', $quantite);
    $requete->bindValue('photo', $contenu, PDO::PARAM_LOB);
    $requete->execute();

    $id_outil = $base->lastInsertId();

    // mettre dans l'historique le stock de départ
    if ($quantite > 0) {
        $sql = "INSERT INTO scientifique.variation_stock_outil (id_outil, id_sso, quantite, motif)
                VALUES (:id_outil, :id_sso, :quantite, 'Nouvel outil')";
        $requete = $base->prepare($sql);
        $requete->execute(['id_outil' => $id_outil, 'id_sso' => $_SESSION['id_sso'], 'quantite' => $quantite]);
    }

    $base->commit();
    header('Location: /gestion/outils?ok=1');
}
catch (Exception $e) {
    $base->rollBack();
    header('Location: /gestion/outils/ajouter?erreur=1');
}
?>
