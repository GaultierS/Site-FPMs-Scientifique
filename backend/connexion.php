<?php
try {
    // pgsql au lieu de mysql. postgres comme nom du conteneur dans le docker-compose du TP4
    $base = new PDO("pgsql:host=postgres;dbname=pglab_database", "pglab", "userchangeme");
    // En cas d'erreur SQL, PHP lance une exception au lieu de continuer en silence
    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>