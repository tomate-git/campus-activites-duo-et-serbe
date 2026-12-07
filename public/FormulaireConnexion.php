<?php
session_start();
require_once(__DIR__ . '/../src/bdd/connexion.php');
$pdo = connecterBase();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["login"]);
    $mdp = $_POST["mdp"];

    $sql = "SELECT id_compte, prenom, mot_de_passe FROM compte WHERE email = '".$email."'";
    $requete = $pdo->query($sql);
    $compte = $requete->fetch(PDO::FETCH_ASSOC);

    if(!empty($compte) && password_verify($mdp, $compte["mot_de_passe"])){
        echo "Connexion réussie, bienvenue ".htmlspecialchars($compte["prenom"], ENT_QUOTES, "UTF-8")." !";
    } else {
        echo "E-mail ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>
<form action="" method="post">
    <label for="login">Email</label>
    <input type="email" name="login" id="login">
    <label for="mdp"></label>
    <input type="password" name="mdp" id="mdp">
    <button type="submit">Se Connecter</button>
</form>
</body>
</html>