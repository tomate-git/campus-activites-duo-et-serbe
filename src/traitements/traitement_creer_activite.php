<?php
session_start();
require_once __DIR__ . "/../../src/bdd/connexion.php";
$pdo = connecterBase();

if (!isset($_SESSION["membre_id"])) {
    header("Location: ../../public/auth/FormulaireConnexion.php?erreur=connexion_requise");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../public/activites/creer_activite.php");
    exit;
}

// Contrôle des champs (partagé avec la modification) : en cas d'erreur, retour au formulaire avec un code
$retour = "../../public/activites/creer_activite.php?erreur=";
require __DIR__ . "/../../src/inclusions/validation_activite.php";

// L'organisateur est le membre connecté : il vient de la session, jamais du formulaire
$sql = "INSERT INTO activite (titre, description, date_activite, lieu, capacite, categorie_id, createur_id)
        VALUES (:titre, :description, :date_activite, :lieu, :capacite, :categorie_id, :createur_id)";
$requete = $pdo->prepare($sql);
$requete->execute([
    "titre" => $titre,
    "description" => $description,
    "date_activite" => $dateSql,
    "lieu" => $lieu,
    "capacite" => $capacite,
    "categorie_id" => $categorieId,
    "createur_id" => $_SESSION["membre_id"]
]);
header("Location: ../../public/activites/mes_activites.php?message=creation_ok", true, 303);
exit;
