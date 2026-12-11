<?php
// retirer_blocage.php :
// supprime un créneau indisponible pas les vraies réservations

require '../verifier_admin.php';

$id_reservation = $_POST['id_reservation'];
$type = $_POST['type'];

try {
    $sql = "DELETE FROM scientifique.reservation
            WHERE id_reservation = :id_reservation AND statut = 'indisponible'";
    $requete = $base->prepare($sql);
    $requete->execute(['id_reservation' => $id_reservation]);

    header('Location: /gestion/reservations?type=' . $type . '&ok=1');
}
catch (Exception $e) {
    header('Location: /gestion/reservations?type=' . $type . '&erreur=1');
}
?>
