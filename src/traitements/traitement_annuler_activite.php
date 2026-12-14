<?php
session_start();
require_once __DIR__ . "/../../src/bdd/connexion.php";
$pdo = connecterBase();

if (!isset($_SESSION["membre_id"])) {
    header("Location: ../../public/auth/FormulaireConnexion.php?erreur=connexion_requise");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../public/activites/mes_activites.php");
    exit;
}
if (!isset($_POST["id_activite"]) || !is_string($_POST["id_activite"])) {
    header("Location: ../../public/activites/mes_activites.php?erreur=activite_introuvable");
    exit;
}
$id = filter_var($_POST["id_activite"], FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header("Location: ../../public/activites/mes_activites.php?erreur=activite_introuvable");
    exit;
}
$membreId = (int) $_SESSION["membre_id"];

$sql = "SELECT createur_id, etat, (date_activite < NOW()) AS passee FROM activite WHERE id = :id";
$requete = $pdo->prepare($sql);
$requete->execute(["id" => $id]);
$activite = $requete->fetch(PDO::FETCH_ASSOC);

if ($activite === false) {
    header("Location: ../../public/activites/mes_activites.php?erreur=activite_introuvable");
    exit;
}
if ((int) $activite["createur_id"] !== $membreId) {
    header("Location: ../../public/activites/mes_activites.php?erreur=droits");
    exit;
}
if ($activite["etat"] !== "ouverte" || (int) $activite["passee"] === 1) {
    header("Location: ../../public/activites/mes_activites.php?erreur=non_modifiable");
    exit;
}

// Annuler = changer l'état. L'activité et ses inscriptions sont conservées.
$sql = "UPDATE activite SET etat = 'annulee' WHERE id = :id AND createur_id = :createur_id";
$requete = $pdo->prepare($sql);
$requete->execute(["id" => $id, "createur_id" => $membreId]);
header("Location: ../../public/activites/mes_activites.php?message=annulation_ok", true, 303);
exit;
