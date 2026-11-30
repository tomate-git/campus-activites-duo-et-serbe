<?php
$serveur = "localhost";
$nomBDD = "sle_boite_a_idee";
$utilisateur = "root";
$motDePasse = "";
$dsn = "mysql:host=" . $serveur
    . ";dbname=" . $nomBDD
    . ";charset=utf8mb4";

$pdo = new PDO($dsn, $utilisateur, $motDePasse);
$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION