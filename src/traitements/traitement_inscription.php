<?php
session_start();
require_once __DIR__ . "/../../src/bdd/connexion.php";
$pdo = connecterBase();

// 1. Je récupère
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../public/auth/FormulaireInscription.php");
    exit;
}
if (!isset($_POST["nom"], $_POST["prenom"], $_POST["email"],
           $_POST["mot_de_passe"], $_POST["confirmation"])) {
    header("Location: ../../public/auth/FormulaireInscription.php?erreur=champs_manquants");
    exit;
}
if (!is_string($_POST["nom"]) || !is_string($_POST["prenom"])
    || !is_string($_POST["email"]) || !is_string($_POST["mot_de_passe"])
    || !is_string($_POST["confirmation"])) {
    header("Location: ../../public/auth/FormulaireInscription.php?erreur=donnees_invalides");
    exit;
}
$nom = trim($_POST["nom"]);
$prenom = trim($_POST["prenom"]);
$email = trim($_POST["email"]);
$motDePasse = $_POST["mot_de_passe"];      // pas de trim() sur un mot de passe
$confirmation = $_POST["confirmation"];

// 2. Je valide
if ($nom === "" || $prenom === "" || $email === "") {
    header("Location: ../../public/auth/FormulaireInscription.php?erreur=champs_vides");
    exit;
}
if (strlen($nom) > 80 || strlen($prenom) > 80 || strlen($email) > 150) {
    header("Location: ../../public/auth/FormulaireInscription.php?erreur=champs_trop_longs");
    exit;
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    header("Location: ../../public/auth/FormulaireInscription.php?erreur=email_invalide");
    exit;
}
if (strlen($motDePasse) < 8) {
    header("Location: ../../public/auth/FormulaireInscription.php?erreur=mdp_court");
    exit;
}
if ($motDePasse !== $confirmation) {
    header("Location: ../../public/auth/FormulaireInscription.php?erreur=confirmation");
    exit;
}

// Unicité de l'adresse électronique : on prévient l'utilisateur avant d'écrire
$sql = "SELECT id FROM compte WHERE email = :email";
$requete = $pdo->prepare($sql);
$requete->execute(["email" => $email]);
if ($requete->fetch(PDO::FETCH_ASSOC) !== false) {
    header("Location: ../../public/auth/FormulaireInscription.php?erreur=email_utilise");
    exit;
}

// 3. J'utilise : hachage puis INSERT préparé
$hachage = password_hash($motDePasse, PASSWORD_DEFAULT);
$sql = "INSERT INTO compte (nom, prenom, email, mot_de_passe)
        VALUES (:nom, :prenom, :email, :mot_de_passe)";
$requete = $pdo->prepare($sql);
try {
    $requete->execute([
        "nom" => $nom,
        "prenom" => $prenom,
        "email" => $email,
        "mot_de_passe" => $hachage
    ]);
} catch (PDOException $e) {
    // La contrainte UNIQUE protège aussi contre deux inscriptions simultanées. Pas de détail SQL affiché.
    header("Location: ../../public/auth/FormulaireInscription.php?erreur=inscription_impossible");
    exit;
}
header("Location: ../../public/auth/FormulaireConnexion.php?message=inscription_ok", true, 303);
exit;
