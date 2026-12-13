<?php
// confirmer_reservation.php :
// reçoit le créneau choisi (local ou imprimante) et l'enregistre s'il est libre

session_start(); // récupérer la session en cours
require '../connexion.php';
require '../compte/verifier_connexion.php';

$id_sso = $_SESSION['id_sso'];

// les champs du formulaire
$type = $_POST['type'];               // local ou imprimante (champ caché envoyé dans l'astro)
$debut = $_POST['debut'];
$fin = $_POST['fin'];
$groupe = $_POST['groupe'] ?? null;   // seulement sur la page du local
$commentaire = $_POST['commentaire'];

// selon le type : quelle colonne remplir, et sur quelle page revenir
if ($type == 'local') {
    $colonne = 'id_local';
    $page = '/local';
} else {
    $colonne = 'id_imprimante';
    $page = '/impression/reservation';
}

// les heures du formulaire sont en heure belge, on en fait des timestamps
$debut_sql = "CAST(:debut AS timestamp) AT TIME ZONE 'Europe/Brussels'";
$fin_sql = "CAST(:fin AS timestamp) AT TIME ZONE 'Europe/Brussels'";

// try/catch : si erreur, renvoie sur la page avec un message d'erreur (pas besoin de transaction car un seul insert)
try {
    // pas de réservation dans le passé
    $sql = "SELECT $debut_sql < now()";
    $requete = $base->prepare($sql);
    $requete->execute(['debut' => $debut]);
    if ($requete->fetchColumn()) { // si c'est vrai, le début est dans le passé
        throw new Exception();
    }

    // le créneau ne doit toucher aucune réservation du même type
    // deux créneaux se chevauchent si chacun commence avant que l'autre finisse
    $sql = "SELECT COUNT(*) FROM scientifique.reservation
            WHERE $colonne = 1 AND statut <> 'refusee'
              AND debut < $fin_sql AND fin > $debut_sql";
    $requete = $base->prepare($sql);
    $requete->execute(['debut' => $debut, 'fin' => $fin]);
    if ($requete->fetchColumn() > 0) { // il faut qu'il n'y en ait pas, donc > 0 = erreur
        throw new Exception();
    }

    // on enregistre la réservation (si la fin est avant le début, c'est la table qui refuse et qui envoie l'exception)
    $sql = "INSERT INTO scientifique.reservation (id_sso, $colonne, debut, fin, groupe, commentaire)
            VALUES (:id_sso, 1, $debut_sql, $fin_sql, :groupe, :commentaire)";
    $requete = $base->prepare($sql);
    $requete->execute(['id_sso' => $id_sso, 'debut' => $debut, 'fin' => $fin,
                       'groupe' => $groupe, 'commentaire' => $commentaire]);

    header("Location: $page?ok=1");
}
// créneau passé, chevauchement ou fin avant début
// meme fonctionnement pour ok et erreur que pour les emprunts d'outils
catch (Exception $e) {
    header("Location: $page?erreur=1");
}
?>
