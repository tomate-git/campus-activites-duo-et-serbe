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

// L'activité, son organisateur, son état et son nombre d'inscrits
$sql = "SELECT createur_id, etat, (date_activite < NOW()) AS passee,
               (SELECT COUNT(*) FROM inscription WHERE activite_id = :id_comptage) AS nb_inscrits
        FROM activite WHERE id = :id";
$requete = $pdo->prepare($sql);
$requete->execute(["id" => $id, "id_comptage" => $id]);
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

$retour = "../../public/activites/modifier_activite.php?id=" . $id . "&erreur=";
require __DIR__ . "/../../src/inclusions/validation_activite.php";

// La capacité ne peut pas descendre sous le nombre d'inscrits
if ($capacite < (int) $activite["nb_inscrits"]) {
    header("Location: " . $retour . "capacite_insuffisante");
    exit;
}

// Le WHERE contient aussi createur_id : on ne modifie que ses propres activités
$sql = "UPDATE activite
        SET titre = :titre, description = :description, date_activite = :date_activite,
            lieu = :lieu, capacite = :capacite, categorie_id = :categorie_id
        WHERE id = :id AND createur_id = :createur_id";
$requete = $pdo->prepare($sql);
$requete->execute([
    "titre" => $titre,
    "description" => $description,
    "date_activite" => $dateSql,
    "lieu" => $lieu,
    "capacite" => $capacite,
    "categorie_id" => $categorieId,
    "id" => $id,
    "createur_id" => $membreId
]);
header("Location: ../../public/activites/mes_activites.php?message=modification_ok", true, 303);
exit;
