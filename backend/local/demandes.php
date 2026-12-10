<?php
// Liste des demandes de réservation du local en attente (réservé aux admins)
session_start();
require '../connexion.php';
header('Content-Type: application/json');

// 1. Il faut être connecté ET admin
$sql = "SELECT est_admin FROM scientifique.utilisateur WHERE id_sso = :id_sso";
$requete = $base->prepare($sql);
$requete->execute(['id_sso' => $_SESSION['id_sso'] ?? '']);
if (!$requete->fetchColumn()) {
    http_response_code(403); // 403 = interdit
    echo json_encode(['erreur' => 'reserve aux admins']);
    exit;
}

// 2. Les demandes en attente, de la plus proche à la plus lointaine,
//    avec l'information "l'utilisateur est-il déjà formé ?"
$sql = "SELECT r.id_reservation,
               r.id_sso,
               to_char(r.debut AT TIME ZONE 'UTC', 'YYYY-MM-DD\"T\"HH24:MI:SS\"Z\"') AS debut,
               to_char(r.fin   AT TIME ZONE 'UTC', 'YYYY-MM-DD\"T\"HH24:MI:SS\"Z\"') AS fin,
               r.groupe,
               r.commentaire,
               u.a_deja_reserve_local AS forme
        FROM scientifique.reservation r
        JOIN scientifique.utilisateur u ON u.id_sso = r.id_sso
        WHERE r.id_local = 1 AND r.statut = 'en_attente'
        ORDER BY r.debut";
$requete = $base->prepare($sql);
$requete->execute();
echo json_encode($requete->fetchAll(PDO::FETCH_ASSOC));
?>
