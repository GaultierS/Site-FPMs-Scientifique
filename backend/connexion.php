<?php
/* =====================================================================
   connexion.php : connexion à la base PostgreSQL (comme au TP4)
   Ce fichier est inclus au début de tous les autres fichiers PHP.
   ===================================================================== */

// "postgres" = nom du service PostgreSQL dans docker-compose (TP4.1)
$base = new PDO(
    'pgsql:host=postgres;port=5432;dbname=pglab_database',
    'pglab',
    'userchangeme'
);

// En cas d'erreur SQL, PDO lance une exception (utile pour le ROLLBACK)
$base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Les résultats sont renvoyés sous forme de tableaux avec le nom des colonnes
$base->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Toutes nos pages répondent en JSON (lu par le frontend Astro)
header('Content-Type: application/json; charset=utf-8');

// Autorise le site Astro (port 4321) à lire nos réponses depuis le navigateur
// (nécessaire pour le calendrier des réservations)
header('Access-Control-Allow-Origin: http://localhost:4321');
