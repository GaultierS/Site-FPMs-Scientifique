<?php
// demandes_bd.php :
// permet d'afficher tous les paniers, c'est un copié collé presque de mes_demandes_bd

require '../verifier_admin.php'; // parce que cette fois c'est uniquement réservé aux admins

// filtre facultatif demandes_bd.php?statut=pret dans l'url (vide = toutes les demandes)
$statut = $_GET['statut'] ?? '';

// une ligne par commande, avec tous ses outils regroupés
$sql = "SELECT p.id_sso, p.id_panier, p.statut,
               to_char(p.date_creation AT TIME ZONE 'Europe/Brussels', 'DD/MM/YYYY HH24:MI') AS date,
               string_agg(po.quantite || ' × ' || o.nom, ', ' ORDER BY o.nom) AS outils
        FROM scientifique.panier p
        JOIN scientifique.panier_outil po ON po.id_panier = p.id_panier
        JOIN scientifique.outil o ON o.id_outil = po.id_outil
        WHERE p.statut LIKE :statut -- comme la recherche de outils_bd : '%' = tous les statuts
        GROUP BY p.id_panier, p.id_sso, p.statut, p.date_creation
        ORDER BY p.date_creation ASC";
$requete = $base->prepare($sql);
$requete->execute(['statut' => '%' . $statut . '%']);

$resultat = $requete->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($resultat);
?>