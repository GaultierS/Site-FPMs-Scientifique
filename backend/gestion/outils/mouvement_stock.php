<?php
// mouvement_stock.php :
// l'admin change la quantite d'un outil, avec un motif

require '../verifier_admin.php';

// formulaire
$id_outil = $_POST['id_outil'];
$quantite = $_POST['quantite'];
$motif = $_POST['motif'];

try {
    $base->beginTransaction();

    // stock > 0 table
    $sql = "UPDATE scientifique.outil
            SET quantite_disponible = quantite_disponible + :quantite
            WHERE id_outil = :id_outil";
    $requete = $base->prepare($sql);
    $requete->execute(['quantite' => $quantite, 'id_outil' => $id_outil]);

    $sql = "INSERT INTO scientifique.variation_stock_outil (id_outil, id_sso, quantite, motif)
            VALUES (:id_outil, :id_sso, :quantite, :motif)";
    $requete = $base->prepare($sql);
    $requete->execute(['id_outil' => $id_outil, 'id_sso' => $_SESSION['id_sso'],
                       'quantite' => $quantite, 'motif' => $motif]);

    $base->commit();
    header('Location: /gestion/outils/modifier?id=' . $id_outil . '&ok=1');
}
catch (Exception $e) {
    $base->rollBack();
    header('Location: /gestion/outils/modifier?id=' . $id_outil . '&erreur=1');
}
?>
