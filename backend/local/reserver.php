<?php
session_start();
require '../connexion.php';

$page = 'http://localhost:4321/local';

// 1. Il faut être connecté (login.php remplit $_SESSION['id_sso'])
if (!isset($_SESSION['id_sso'])) {
    header("Location: $page?erreur=connexion");
    exit;
}

// 2. Lecture du formulaire (heures belges, ex: 2026-12-11T14:00)
$debut       = $_POST['debut'] ?? '';
$fin         = $_POST['fin'] ?? '';
$groupe      = ($_POST['groupe'] ?? '') ?: null;
$commentaire = ($_POST['commentaire'] ?? '') ?: null;

if ($debut == '' || $fin == '' || $fin <= $debut) {
    header("Location: $page?erreur=dates");
    exit;
}

// 2 bis. Pas de réservation dans le passé (heure belge)
$fuseau = new DateTimeZone('Europe/Brussels');
if (new DateTime($debut, $fuseau) < new DateTime('now', $fuseau)) {
    header("Location: $page?erreur=passe");
    exit;
}

// 3. Le créneau touche-t-il une réservation existante, même d'une minute ?
//    (acceptée ou en attente : tout ce que le calendrier affiche en rouge)
//    Deux créneaux se chevauchent si chacun commence avant que l'autre finisse.
//    10h-12h puis 12h-14h ne se chevauchent pas : on peut réserver juste après.
$sql = "SELECT COUNT(*) FROM scientifique.reservation
        WHERE id_local = 1 AND statut IN ('en_attente', 'acceptee')
          AND debut < CAST(:fin AS timestamp) AT TIME ZONE 'Europe/Brussels'
          AND fin   > CAST(:debut AS timestamp) AT TIME ZONE 'Europe/Brussels'";
$requete = $base->prepare($sql);
$requete->execute(['debut' => $debut, 'fin' => $fin]);
if ($requete->fetchColumn() > 0) {
    header("Location: $page?erreur=occupe");
    exit;
}

// 4. L'utilisateur a-t-il déjà fait la formation du local ?
//    (a_deja_reserve_local passe à true quand un admin valide sa première demande)
$sql = "SELECT a_deja_reserve_local FROM scientifique.utilisateur WHERE id_sso = :id_sso";
$requete = $base->prepare($sql);
$requete->execute(['id_sso' => $_SESSION['id_sso']]);
$forme = (bool) $requete->fetchColumn();

// Formé : acceptée directement. Pas encore formé : en attente de validation par un admin.
$statut = $forme ? 'acceptee' : 'en_attente';

// 5. Enregistrement de la réservation
$sql = "INSERT INTO scientifique.reservation (id_sso, id_local, debut, fin, groupe, commentaire, statut)
        VALUES (:id_sso, 1,
                CAST(:debut AS timestamp) AT TIME ZONE 'Europe/Brussels',
                CAST(:fin AS timestamp) AT TIME ZONE 'Europe/Brussels',
                :groupe, :commentaire, :statut)";
$requete = $base->prepare($sql);
$requete->execute([
    'id_sso'      => $_SESSION['id_sso'],
    'debut'       => $debut,
    'fin'         => $fin,
    'groupe'      => $groupe,
    'commentaire' => $commentaire,
    'statut'      => $statut,
]);

header("Location: $page?ok=$statut");
exit;
?>
