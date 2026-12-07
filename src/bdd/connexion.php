<?php
function connecterBase(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $serveur = "localhost";
        $nomBDD = "campus_activites";
        $utilisateur = "root";
        $motDePasse = "";
        $dsn = "mysql:host=" . $serveur
            . ";dbname=" . $nomBDD
            . ";charset=utf8mb4";

        $pdo = new PDO($dsn, $utilisateur, $motDePasse, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
