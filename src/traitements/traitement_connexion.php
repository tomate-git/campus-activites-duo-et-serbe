<?php
session_start();
require_once __DIR__ . "/../../src/bdd/connexion.php";
$pdo = connecterBase();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../public/auth/FormulaireConnexion.php");
    exit;
}
if (!isset($_POST["email"], $_POST["mot_de_passe"])
    || !is_string($_POST["email"])
    || !is_string($_POST["mot_de_passe"])) {
    header("Location: ../../public/auth/FormulaireConnexion.php?erreur=identifiants");
    exit;
}
$email = trim($_POST["email"]);
$motDePasse = $_POST["mot_de_passe"];

$sql = "SELECT id, prenom, mot_de_passe FROM compte WHERE email = :email";
$requete = $pdo->prepare($sql);
$requete->execute(["email" => $email]);
$compte = $requete->fetch(PDO::FETCH_ASSOC);

// Même message pour un compte absent et pour un mauvais mot de passe
if ($compte === false) {
    header("Location: ../../public/auth/FormulaireConnexion.php?erreur=identifiants");
    exit;
}
if (!password_verify($motDePasse, $compte["mot_de_passe"])) {
    header("Location: ../../public/auth/FormulaireConnexion.php?erreur=identifiants");
    exit;
}

// Connexion réussie : nouvel identifiant de session, puis on mémorise le membre
session_regenerate_id(true);
$_SESSION["membre_id"] = $compte["id"];
$_SESSION["prenom"] = $compte["prenom"];
header("Location: ../../public/index.php?message=connexion_ok", true, 303);
exit;
