<?php
// Un admin accepte ou refuse une demande de réservation du local
session_start();
require '../connexion.php';

$page = 'http://localhost:4321/admin-local';

// 1. Il faut être connecté ET admin
$sql = "SELECT est_admin FROM scientifique.utilisateur WHERE id_sso = :id_sso";
$requete = $base->prepare($sql);
$requete->execute(['id_sso' => $_SESSION['id_sso'] ?? '']);
if (!$requete->fetchColumn()) {
    header("Location: $page?erreur=admin");
    exit;
}

$id_reservation = $_POST['id_reservation'] ?? '';
$action = $_POST['action'] ?? '';

if ($action == 'accepter') {
    // La demande est acceptée...
    $sql = "UPDATE scientifique.reservation SET statut = 'acceptee'
            WHERE id_reservation = :id AND statut = 'en_attente'
            RETURNING id_sso";
    $requete = $base->prepare($sql);
    $requete->execute(['id' => $id_reservation]);
    $id_sso = $requete->fetchColumn();

    // ...et l'utilisateur est considéré comme formé : ses prochaines réservations
    // seront acceptées directement
    if ($id_sso) {
        $sql = "UPDATE scientifique.utilisateur SET a_deja_reserve_local = true WHERE id_sso = :id_sso";
        $requete = $base->prepare($sql);
        $requete->execute(['id_sso' => $id_sso]);
    }
} elseif ($action == 'refuser') {
    // Refusée : le créneau se libère dans le calendrier
    $sql = "UPDATE scientifique.reservation SET statut = 'refusee'
            WHERE id_reservation = :id AND statut = 'en_attente'";
    $requete = $base->prepare($sql);
    $requete->execute(['id' => $id_reservation]);
}

header("Location: $page");
exit;
?>
