<?php
// Contrôle des champs d'une activité, partagé par la création et la modification.
// Avant l'inclusion : $pdo (connexion) et $retour (début de l'URL de retour, ex. "../../public/activites/creer_activite.php?erreur=").
// Après l'inclusion : $titre, $description, $dateSql, $lieu, $capacite, $categorieId sont valides
// (en cas d'erreur, on redirige avec un code et le script s'arrête).

if (!isset($_POST["titre"], $_POST["description"], $_POST["date_activite"],
           $_POST["lieu"], $_POST["capacite"], $_POST["categorie_id"])) {
    header("Location: " . $retour . "champs_manquants");
    exit;
}
if (!is_string($_POST["titre"]) || !is_string($_POST["description"]) || !is_string($_POST["date_activite"])
    || !is_string($_POST["lieu"]) || !is_string($_POST["capacite"]) || !is_string($_POST["categorie_id"])) {
    header("Location: " . $retour . "donnees_invalides");
    exit;
}

$titre = trim($_POST["titre"]);
$description = trim($_POST["description"]);
$dateSaisie = trim($_POST["date_activite"]);
$lieu = trim($_POST["lieu"]);
$capaciteSaisie = trim($_POST["capacite"]);
$categorieSaisie = trim($_POST["categorie_id"]);

if ($titre === "" || $description === "" || $dateSaisie === "" || $lieu === ""
    || $capaciteSaisie === "" || $categorieSaisie === "") {
    header("Location: " . $retour . "champs_vides");
    exit;
}
if (strlen($titre) > 120 || strlen($lieu) > 120) {
    header("Location: " . $retour . "champs_trop_longs");
    exit;
}

// Capacité : entier strictement positif
$capacite = filter_var($capaciteSaisie, FILTER_VALIDATE_INT);
if ($capacite === false || $capacite < 1 || $capacite > 1000) {
    header("Location: " . $retour . "capacite_invalide");
    exit;
}

// Catégorie : identifiant entier d'une catégorie qui existe
$categorieId = filter_var($categorieSaisie, FILTER_VALIDATE_INT);
if ($categorieId === false || $categorieId < 1) {
    header("Location: " . $retour . "categorie_invalide");
    exit;
}
$requete = $pdo->prepare("SELECT id FROM categorie WHERE id = :id");
$requete->execute(["id" => $categorieId]);
if ($requete->fetch(PDO::FETCH_ASSOC) === false) {
    header("Location: " . $retour . "categorie_invalide");
    exit;
}

// Date : le champ datetime-local envoie "2026-12-20T14:00". On la reconvertit pour vérifier qu'elle existe.
$dateSql = str_replace("T", " ", $dateSaisie) . ":00";
$horodatage = strtotime($dateSql);
if (strlen($dateSaisie) !== 16 || $horodatage === false || date("Y-m-d H:i:s", $horodatage) !== $dateSql) {
    header("Location: " . $retour . "date_invalide");
    exit;
}
// "Dans le futur" se vérifie avec l'horloge de MySQL, la même que celle du catalogue (NOW()).
$requete = $pdo->prepare("SELECT :date_activite > NOW() AS futur");
$requete->execute(["date_activite" => $dateSql]);
$resultat = $requete->fetch(PDO::FETCH_ASSOC);
if ((int) $resultat["futur"] !== 1) {
    header("Location: " . $retour . "date_passee");
    exit;
}
