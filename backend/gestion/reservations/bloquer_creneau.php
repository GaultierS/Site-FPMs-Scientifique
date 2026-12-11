<?php
// bloquer_creneau.php :
// l'admin rend un créneau indisponible, répété chaque semaine pendant n semaines

require '../verifier_admin.php';

$type = $_POST['type'];
$debut = $_POST['debut'];
$fin = $_POST['fin'];
$motif = $_POST['motif'];
$semaines = $_POST['semaines'];

// comme confirmer_reservation.php
if ($type == 'local') {
    $colonne = 'id_local';
} else {
    $colonne = 'id_imprimante';
}
$debut_sql = "CAST(:debut AS timestamp) AT TIME ZONE 'Europe/Brussels'";
$fin_sql = "CAST(:fin AS timestamp) AT TIME ZONE 'Europe/Brussels'";

// plusieurs insert -> transaction
try {
    $base->beginTransaction();

    // idem confirmer_reservation
    $sql = "SELECT COUNT(*) FROM scientifique.reservation
            WHERE $colonne = 1 AND statut <> 'refusee'
              AND debut < $fin_sql AND fin > $debut_sql";
    $verification = $base->prepare($sql);

    $sql = "INSERT INTO scientifique.reservation (id_sso, $colonne, debut, fin, groupe, statut)
            VALUES (:id_sso, 1, $debut_sql, $fin_sql, :motif, 'indisponible')";
    $requete = $base->prepare($sql);

    // on décale les dates de $i semaines
    for ($i = 0; $i < $semaines; $i++) {
        $debut_i = date('Y-m-d H:i', strtotime($debut . ' +' . $i . ' week'));
        $fin_i = date('Y-m-d H:i', strtotime($fin . ' +' . $i . ' week'));

        // une seule semaine déjà prise -> on annule tout (rollBack)
        $verification->execute(['debut' => $debut_i, 'fin' => $fin_i]);
        if ($verification->fetchColumn() > 0) {
            throw new Exception();
        }

        $requete->execute(['id_sso' => $_SESSION['id_sso'], 'debut' => $debut_i,
                           'fin' => $fin_i, 'motif' => $motif]);
    }

    $base->commit();
    header('Location: /gestion/reservations?type=' . $type . '&ok=1');
}
catch (Exception $e) {
    $base->rollBack();
    header('Location: /gestion/reservations?type=' . $type . '&erreur=1');
}
?>
