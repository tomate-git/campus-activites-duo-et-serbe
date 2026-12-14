<?php
session_start();
require_once __DIR__ . "/../../src/bdd/connexion.php";
$pdo = connecterBase();

if (!isset($_SESSION["membre_id"])) {
    header("Location: ../../public/auth/FormulaireConnexion.php?erreur=connexion_requise");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../public/activites/mes_inscriptions.php");
    exit;
}
if (!isset($_POST["id_activite"]) || !is_string($_POST["id_activite"])) {
    header("Location: ../../public/activites/mes_inscriptions.php?erreur=activite_introuvable");
    exit;
}
$idActivite = filter_var($_POST["id_activite"], FILTER_VALIDATE_INT);
if ($idActivite === false || $idActivite < 1) {
    header("Location: ../../public/activites/mes_inscriptions.php?erreur=activite_introuvable");
    exit;
}
$membreId = (int) $_SESSION["membre_id"];

// Se désister n'est possible que d'une activité à venir et ouverte
$sql = "SELECT etat, (date_activite < NOW()) AS passee FROM activite WHERE id = :id";
$requete = $pdo->prepare($sql);
$requete->execute(["id" => $idActivite]);
$activite = $requete->fetch(PDO::FETCH_ASSOC);
if ($activite === false) {
    header("Location: ../../public/activites/mes_inscriptions.php?erreur=activite_introuvable");
    exit;
}
if ($activite["etat"] !== "ouverte" || (int) $activite["passee"] === 1) {
    header("Location: ../../public/activites/mes_inscriptions.php?erreur=desistement_impossible");
    exit;
}

// On ne supprime que l'inscription du membre connecté (compte_id vient de la session, jamais du formulaire)
$requete = $pdo->prepare("DELETE FROM inscription WHERE compte_id = :membre AND activite_id = :activite");
$requete->execute(["membre" => $membreId, "activite" => $idActivite]);
if ($requete->rowCount() === 0) {
    header("Location: ../../public/activites/mes_inscriptions.php?erreur=desistement_impossible");
    exit;
}
header("Location: ../../public/activites/mes_inscriptions.php?message=desistement_ok", true, 303);
exit;
