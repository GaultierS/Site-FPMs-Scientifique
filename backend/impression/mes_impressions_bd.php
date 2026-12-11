<?php
// mes_impressions_bd.php :
// permet d'afficher toutes les demandes d'impression en bas de la page de dépôt de fichier

session_start();
require '../connexion.php';

// si l'utilisateur est pas connecté, on affiche rien et on renvoi un tableau vide
if (!isset($_SESSION['id_sso'])) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT to_char(date_envoi AT TIME ZONE 'Europe/Brussels', 'DD/MM/YYYY HH24:MI') AS date,
               nom_fichier, statut
        FROM scientifique.impression
        WHERE id_sso = :id_sso
        ORDER BY date_envoi DESC";
$requete = $base->prepare($sql);
$requete->execute(['id_sso' => $_SESSION['id_sso']]);

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>
