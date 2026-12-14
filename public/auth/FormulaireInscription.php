<?php
session_start();
// Un membre déjà connecté n'a rien à faire ici
if (isset($_SESSION["membre_id"])) {
    header("Location: ../index.php");
    exit;
}
$titrePage = "Inscription";
require __DIR__ . "/../../src/inclusions/entete.php";
?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <h1 class="mb-4">Créer un compte</h1>
            <form action="../../src/traitements/traitement_inscription.php" method="post">
                <div class="mb-3">
                    <label class="form-label" for="nom">Nom</label>
                    <input class="form-control" type="text" name="nom" id="nom" maxlength="80" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="prenom">Prénom</label>
                    <input class="form-control" type="text" name="prenom" id="prenom" maxlength="80" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Adresse électronique</label>
                    <input class="form-control" type="email" name="email" id="email" maxlength="150" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="mot_de_passe">Mot de passe</label>
                    <input class="form-control" type="password" name="mot_de_passe" id="mot_de_passe" minlength="8" required>
                    <div class="form-text">8 caractères minimum.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="confirmation">Confirmer le mot de passe</label>
                    <input class="form-control" type="password" name="confirmation" id="confirmation" required>
                </div>
                <button class="btn btn-primary" type="submit">S'inscrire</button>
                <a class="ms-2" href="FormulaireConnexion.php">J'ai déjà un compte</a>
            </form>
        </div>
    </div>
</main>
<?php require __DIR__ . "/../../src/inclusions/pied.php"; ?>
