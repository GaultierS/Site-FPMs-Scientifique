<?php
// outils_bd.php :
// Renvoie la liste des outils recherchés en json après un select.

require '../connexion.php';

// recherche facultative outils_bd.php?recherche=mar dans l'url
$recherche = $_GET['recherche'] ?? '';

$sql = "SELECT id_outil, nom, quantite_disponible,
               photo IS NOT NULL AS a_photo
        FROM scientifique.outil
        WHERE nom ILIKE :recherche -- ILIKE check sans faire attention aux majuscules
        ORDER BY nom";             // Ordre alphabétique

$requete = $base->prepare($sql);
$requete->execute(['recherche' => '%' . $recherche . '%']);

$outils = $requete->fetchAll(PDO::FETCH_ASSOC); // tableau champs - valeurs
echo json_encode($outils);                      // envoyer le tableau json
?>