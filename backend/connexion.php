<?php
// connexion.php :
// connexion à la base de données PostgreSQL

$base = new PDO("pgsql:host=postgres; dbname=pglab_database", "pglab", "userchangeme");
?>