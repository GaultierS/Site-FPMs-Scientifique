<?php
// changer_statut_reservation.php :
// l'admin accepte ou refuse une réservation (comme changer_statut_demande.php)

require '../verifier_admin.php';

// formulaire chaché
$id_reservation = $_POST['id_reservation'];
$statut = $_POST['statut'];
$type = $_POST['type']; // pour revenir sur le bon onglet

try {
    // le check de la table refuse un statut inconnu
    $sql = "UPDATE scientifique.reservation SET statut = :statut WHERE id_reservation = :id_reservation";
    $requete = $base->prepare($sql);
    $requete->execute(['statut' => $statut, 'id_reservation' => $id_reservation]);

    header('Location: /gestion/reservations?type=' . $type . '&ok=1');
}
catch (Exception $e) {
    header('Location: /gestion/reservations?type=' . $type . '&erreur=1');
}
?>
