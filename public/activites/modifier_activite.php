<?php
session_start();
if (!isset($_SESSION["membre_id"])) {
    header("Location: ../auth/FormulaireConnexion.php?erreur=connexion_requise");
    exit;
}
require_once __DIR__ . "/../../src/bdd/connexion.php";
$pdo = connecterBase();

if (!isset($_GET["id"]) || !is_string($_GET["id"])) {
    header("Location: mes_activites.php?erreur=activite_introuvable");
    exit;
}
$id = filter_var($_GET["id"], FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header("Location: mes_activites.php?erreur=activite_introuvable");
    exit;
}

$sql = "SELECT id, titre, description, date_activite, lieu, capacite, categorie_id, createur_id, etat,
               (date_activite < NOW()) AS passee
        FROM activite WHERE id = :id";
$requete = $pdo->prepare($sql);
$requete->execute(["id" => $id]);
$activite = $requete->fetch(PDO::FETCH_ASSOC);

if ($activite === false) {
    header("Location: mes_activites.php?erreur=activite_introuvable");
    exit;
}
// Seul l'organisateur peut modifier, même si l'identifiant a été changé à la main dans l'URL
if ((int) $activite["createur_id"] !== (int) $_SESSION["membre_id"]) {
    header("Location: mes_activites.php?erreur=droits");
    exit;
}
if ($activite["etat"] !== "ouverte" || (int) $activite["passee"] === 1) {
    header("Location: mes_activites.php?erreur=non_modifiable");
    exit;
}

$categories = $pdo->query("SELECT id, nom FROM categorie ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$dateChamp = date("Y-m-d\TH:i", strtotime($activite["date_activite"]));

$titrePage = "Modifier l'activité";
require __DIR__ . "/../../src/inclusions/entete.php";
?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            <h1 class="mb-4">Modifier l'activité</h1>
            <form action="../../src/traitements/traitement_modifier_activite.php" method="post">
                <input type="hidden" name="id_activite" value="<?= (int) $activite["id"] ?>">
                <div class="mb-3">
                    <label class="form-label" for="titre">Titre</label>
                    <input class="form-control" type="text" name="titre" id="titre" maxlength="120" required value="<?= h($activite["titre"]) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="description">Description</label>
                    <textarea class="form-control" name="description" id="description" rows="4" required><?= h($activite["description"]) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="categorie_id">Catégorie</label>
                    <select class="form-select" name="categorie_id" id="categorie_id" required>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= (int) $categorie["id"] ?>"<?= ((int) $categorie["id"] === (int) $activite["categorie_id"]) ? " selected" : "" ?>>
                                <?= h($categorie["nom"]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="date_activite">Date et heure</label>
                    <input class="form-control" type="datetime-local" name="date_activite" id="date_activite" required value="<?= h($dateChamp) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="lieu">Lieu</label>
                    <input class="form-control" type="text" name="lieu" id="lieu" maxlength="120" required value="<?= h($activite["lieu"]) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="capacite">Capacité (nombre de places)</label>
                    <input class="form-control" type="number" name="capacite" id="capacite" min="1" max="1000" required value="<?= (int) $activite["capacite"] ?>">
                </div>
                <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
                <a class="ms-2" href="mes_activites.php">Retour</a>
            </form>
        </div>
    </div>
</main>
<?php require __DIR__ . "/../../src/inclusions/pied.php"; ?>
