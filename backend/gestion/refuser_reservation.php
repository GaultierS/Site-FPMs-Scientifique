<?php
// refuser_reservation.php :
// l'admin refuse une réservation et le créneau est libéré

require 'verifier_admin.php';

// formulaire caché
$id_reservation = $_POST['id_reservation'];

try {
    $sql = "UPDATE scientifique.reservation SET statut = 'refusee' WHERE id_reservation = :id_reservation";
    $requete = $base->prepare($sql);
    $requete->execute(['id_reservation' => $id_reservation]);

    header('Location: /gestion/reservations?ok=1');
}
catch (Exception $e) {
    header('Location: /gestion/reservations?erreur=1');
}
?>
