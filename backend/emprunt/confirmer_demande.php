<?php
// confirmer_demande.php :
// reçoit tout le panier et crée la demande dans une transaction

session_start(); // récupérer la session en cours
require '../connexion.php';
require '../compte/verifier_connexion.php';

$id_sso = $_SESSION['id_sso'];

// on fait un try/catch pour ne valider la transaction que si tout fonctionne, sinon on annule tout
try {
    $base->beginTransaction();

    // On ajoute le panier à sa table
    $sql = "INSERT INTO scientifique.panier (id_sso) VALUES (:id_sso)";
    $requete = $base->prepare($sql);
    $requete->execute(['id_sso' => $id_sso]);

    $id_panier = $base->lastInsertId();

    // pour chaque outil choisi, on l'ajoute à la demande et on le retire du stock
    // si il n'y a pas assez de stock, onrefuse et on envoie l'exception
    $nb_outils_ajoutes = 0;
    foreach ($_POST['quantite'] as $id_outil => $quantite) {
        if ($quantite > 0) {
            // ajout au panier
            $sql = "INSERT INTO scientifique.panier_outil (id_panier, id_outil, quantite)
                    VALUES (:id_panier, :id_outil, :quantite)";
            $requete = $base->prepare($sql);
            $requete->execute(['id_panier' => $id_panier, 'id_outil' => $id_outil, 'quantite' => $quantite]);
            
            // retrait du stock
            $sql = "UPDATE scientifique.outil
                    SET quantite_disponible = quantite_disponible - :quantite
                    WHERE id_outil = :id_outil";
            $requete = $base->prepare($sql);
            $requete->execute(['quantite' => $quantite, 'id_outil' => $id_outil]);

            // sortie du stock dans l'historique
            $sql = "INSERT INTO scientifique.variation_stock_outil (id_outil, id_sso, quantite, motif)
                    VALUES (:id_outil, :id_sso, :quantite, :motif)";
            $requete = $base->prepare($sql);
            $requete->execute(['id_outil' => $id_outil, 'id_sso' => $id_sso, 'quantite' => -$quantite,
                               'motif' => 'Demande d\'emprunt n°' . $id_panier]);

            $nb_outils_ajoutes++;
        }
    }

    // Probleme si on n'a rien ajouté
    if ($nb_outils_ajoutes == 0) {
        throw new Exception();
    }

    // valider la transaction
    $base->commit();
    header('Location: /emprunt?ok=1');
}
// On annule la transaction si on manque de stock ou si le panier est vide
catch (Exception $e) {
    $base->rollBack();
    header('Location: /emprunt?erreur=1');
}
?>
