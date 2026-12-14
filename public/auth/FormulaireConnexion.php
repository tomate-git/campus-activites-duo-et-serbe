<?php
session_start();
if (isset($_SESSION["membre_id"])) {
    header("Location: ../index.php");
    exit;
}
$titrePage = "Connexion";
require __DIR__ . "/../../src/inclusions/entete.php";
?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <h1 class="mb-4">Connexion</h1>
            <form action="../../src/traitements/traitement_connexion.php" method="post">
                <div class="mb-3">
                    <label class="form-label" for="email">Adresse électronique</label>
                    <input class="form-control" type="email" name="email" id="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="mot_de_passe">Mot de passe</label>
                    <input class="form-control" type="password" name="mot_de_passe" id="mot_de_passe" required>
                </div>
                <button class="btn btn-primary" type="submit">Se connecter</button>
                <a class="ms-2" href="FormulaireInscription.php">Créer un compte</a>
            </form>
        </div>
    </div>
</main>
<?php require __DIR__ . "/../../src/inclusions/pied.php"; ?>
