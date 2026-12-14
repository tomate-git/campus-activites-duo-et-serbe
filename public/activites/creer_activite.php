<?php
session_start();
if (!isset($_SESSION["membre_id"])) {
    header("Location: ../auth/FormulaireConnexion.php?erreur=connexion_requise");
    exit;
}
require_once __DIR__ . "/../../src/bdd/connexion.php";
$pdo = connecterBase();

$categories = $pdo->query("SELECT id, nom FROM categorie ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

$titrePage = "Proposer une activité";
require __DIR__ . "/../../src/inclusions/entete.php";
?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            <h1 class="mb-4">Proposer une activité</h1>
            <form action="../../src/traitements/traitement_creer_activite.php" method="post">
                <div class="mb-3">
                    <label class="form-label" for="titre">Titre</label>
                    <input class="form-control" type="text" name="titre" id="titre" maxlength="120" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="description">Description</label>
                    <textarea class="form-control" name="description" id="description" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="categorie_id">Catégorie</label>
                    <select class="form-select" name="categorie_id" id="categorie_id" required>
                        <option value="">Choisir une catégorie</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= (int) $categorie["id"] ?>"><?= h($categorie["nom"]) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="date_activite">Date et heure</label>
                    <input class="form-control" type="datetime-local" name="date_activite" id="date_activite" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="lieu">Lieu</label>
                    <input class="form-control" type="text" name="lieu" id="lieu" maxlength="120" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="capacite">Capacité (nombre de places)</label>
                    <input class="form-control" type="number" name="capacite" id="capacite" min="1" max="1000" required>
                </div>
                <button class="btn btn-primary" type="submit">Publier l'activité</button>
                <a class="ms-2" href="mes_activites.php">Annuler</a>
            </form>
        </div>
    </div>
</main>
<?php require __DIR__ . "/../../src/inclusions/pied.php"; ?>
