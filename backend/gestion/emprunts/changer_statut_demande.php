<?php
// changer_statut_demande.php :
// l'admin change le statut d'une demande d'emprunt (pret, rendu, refuse)

require '../verifier_admin.php'; // Faut toujours être admin

// les champs du formulaire cachés de la page admin
$id_panier = $_POST['id_panier'];
$statut = $_POST['statut'];

try {
    $base->beginTransaction(); // Pour pouvoir faire un roolback

    // bloqué si le statut n'est pas possible dans la table
    $sql = "UPDATE scientifique.panier SET statut = :statut WHERE id_panier = :id_panier";
    $requete = $base->prepare($sql);
    $requete->execute(['statut' => $statut, 'id_panier' => $id_panier]);

    // si c'est rendu ou refusé, on remet les outils dans le stock
    if ($statut == 'rendu' || $statut == 'refuse') {
        // récuperer les outils et les quantités
        $sql = "SELECT id_outil, quantite FROM scientifique.panier_outil WHERE id_panier = :id_panier";
        $requete = $base->prepare($sql);
        $requete->execute(['id_panier' => $id_panier]);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

        // on rajoute chaque quantité au stock de l'outil
        foreach ($lignes as $ligne) {
            $sql = "UPDATE scientifique.outil
                    SET quantite_disponible = quantite_disponible + :quantite
                    WHERE id_outil = :id_outil";
            $requete = $base->prepare($sql);
            $requete->execute(['quantite' => $ligne['quantite'], 'id_outil' => $ligne['id_outil']]);

            // retour dans le stock dans l'historique
            $sql = "INSERT INTO scientifique.variation_stock_outil (id_outil, id_sso, quantite, motif)
                    VALUES (:id_outil, :id_sso, :quantite, :motif)";
            $requete = $base->prepare($sql);
            $requete->execute(['id_outil' => $ligne['id_outil'], 'id_sso' => $_SESSION['id_sso'],
                               'quantite' => $ligne['quantite'], 'motif' => 'Demande n°' . $id_panier . ' : ' . $statut]);
        }
    }

    // c'est bon, on valide la transaction
    $base->commit();
    header('Location: /gestion/emprunts?ok=1'); // toujours pareil avec ok et erreur comme emprunts et le reste
}
// une erreur donc on annule tout
catch (Exception $e) {
    $base->rollBack();
    header('Location: /gestion/emprunts?erreur=1');
}
?>