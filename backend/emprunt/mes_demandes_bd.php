<?php
// mes_demandes_bd.php :
// permet d'afficher tous les paniers commandé en bas de la pages d'emprunt

session_start();
require '../connexion.php';

// si l'utilisateur est pas connecté, on affiche rien et on renvoi un tableau vide
if (!isset($_SESSION['id_sso'])) {
    echo json_encode([]);
    exit;
}

// une ligne par commande, avec tous ses outils regroupés
$sql = "SELECT p.id_panier, p.statut,
               to_char(p.date_creation AT TIME ZONE 'Europe/Brussels', 'DD/MM/YYYY HH24:MI') AS date,
               string_agg(po.quantite || ' × ' || o.nom, ', ' ORDER BY o.nom) AS outils
        FROM scientifique.panier p
        JOIN scientifique.panier_outil po ON po.id_panier = p.id_panier
        JOIN scientifique.outil o ON o.id_outil = po.id_outil
        WHERE p.id_sso = :id_sso
        GROUP BY p.id_panier, p.statut, p.date_creation
        ORDER BY p.date_creation DESC";
$requete = $base->prepare($sql);
$requete->execute(['id_sso' => $_SESSION['id_sso']]);

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>