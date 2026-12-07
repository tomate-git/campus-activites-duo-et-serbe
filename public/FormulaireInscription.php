<?php
require_once(__DIR__ . '/../src/bdd/connexion.php');
$pdo = connecterBase();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['mdp'] === $_POST['Cmdp']) {
        $email = trim($_POST["email"]);
        $nom = trim($_POST["nom"]);
        $prenom = trim($_POST["prenom"]);
        $mdp = trim($_POST["mdp"]);
        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $sql = "INSERT INTO compte (nom, prenom, email, mot_de_passe) VALUES ('".$nom."', '".$prenom."', '".$email."', '".$hash."')";
        $pdo->query($sql);

        echo "Inscription réussie !";
    } else {
        echo "Les mots de passe ne correspondent pas, veuillez reesseyer";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
<form action="" method="post">
    <label for="nom">Votre nom : </label>
    <input type="text" name="nom" id="nom"><br>
    <label for="prenom">Votre prénom : </label>
    <input type="text" name="prenom" id="prenom"><br>
    <label for="email">Votre Adresse Electronique : </label>
    <input type="email" name="email" id="email"><br>
    <label for="mdp">Défenir votre mot de passe : </label>
    <input type="password" name="mdp" id="mdp"><br>
    <label for="Cmdp">Confirmer votre mot de passe</label>
    <input type="password" name="Cmdp" id="Cmdp"><br>
    <button type="submit">S'inscrire</button>
</form>
</body>
</html>