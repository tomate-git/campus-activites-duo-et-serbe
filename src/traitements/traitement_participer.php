<?php
session_start();
require_once __DIR__ . "/../../src/bdd/connexion.php";
$pdo = connecterBase();

// Droits : il faut être connecté, la protection du formulaire ne suffit pas
if (!isset($_SESSION["membre_id"])) {
    header("Location: ../../public/auth/FormulaireConnexion.php?erreur=connexion_requise");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../public/activites/activites.php");
    exit;
}
if (!isset($_POST["id_activite"]) || !is_string($_POST["id_activite"])) {
    header("Location: ../../public/activites/activites.php?erreur=activite_introuvable");
    exit;
}
$idActivite = filter_var($_POST["id_activite"], FILTER_VALIDATE_INT);
if ($idActivite === false || $idActivite < 1) {
    header("Location: ../../public/activites/activites.php?erreur=activite_introuvable");
    exit;
}
$membreId = (int) $_SESSION["membre_id"];
$retour = "../../public/activites/activites.php?id=" . $idActivite . "&erreur=";

// L'activité existe-t-elle, et dans quel état ?
$sql = "SELECT createur_id, capacite, etat, (date_activite < NOW()) AS passee,
               (SELECT COUNT(*) FROM inscription WHERE activite_id = :id_comptage) AS nb_inscrits
        FROM activite WHERE id = :id";
$requete = $pdo->prepare($sql);
$requete->execute(["id" => $idActivite, "id_comptage" => $idActivite]);
$activite = $requete->fetch(PDO::FETCH_ASSOC);
if ($activite === false) {
    header("Location: ../../public/activites/activites.php?erreur=activite_introuvable");
    exit;
}

if ((int) $activite["createur_id"] === $membreId) {
    header("Location: " . $retour . "organisateur");
    exit;
}
if ($activite["etat"] !== "ouverte") {
    header("Location: " . $retour . "activite_annulee");
    exit;
}
if ((int) $activite["passee"] === 1) {
    header("Location: " . $retour . "activite_passee");
    exit;
}

// Déjà inscrit ?
$requete = $pdo->prepare("SELECT id FROM inscription WHERE compte_id = :membre AND activite_id = :activite");
$requete->execute(["membre" => $membreId, "activite" => $idActivite]);
if ($requete->fetch(PDO::FETCH_ASSOC) !== false) {
    header("Location: " . $retour . "deja_inscrit");
    exit;
}

// Places restantes : capacité moins inscriptions
if ((int) $activite["nb_inscrits"] >= (int) $activite["capacite"]) {
    header("Location: " . $retour . "activite_complete");
    exit;
}

// Inscription. La base protège aussi : UNIQUE (doublon) et déclencheur (capacité, deux clics simultanés).
$requete = $pdo->prepare("INSERT INTO inscription (compte_id, activite_id) VALUES (:membre, :activite)");
try {
    $requete->execute(["membre" => $membreId, "activite" => $idActivite]);
} catch (PDOException $e) {
    if ($e->getCode() === "23000") {
        header("Location: " . $retour . "deja_inscrit");
    } elseif ($e->getCode() === "45000") {
        header("Location: " . $retour . "activite_complete");
    } else {
        header("Location: " . $retour . "participation_impossible");
    }
    exit;
}
header("Location: ../../public/activites/mes_inscriptions.php?message=participation_ok", true, 303);
exit;
