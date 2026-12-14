<?php
session_start();
if (!isset($_SESSION["membre_id"])) {
    header("Location: ../auth/FormulaireConnexion.php?erreur=connexion_requise");
    exit;
}
require_once __DIR__ . "/../../src/bdd/connexion.php";
$pdo = connecterBase();

$sql = "SELECT a.id, a.titre, a.date_activite, a.lieu, a.capacite, a.etat,
               (a.date_activite < NOW()) AS passee,
               c.nom AS categorie,
               (SELECT COUNT(*) FROM inscription i WHERE i.activite_id = a.id) AS nb_inscrits
        FROM activite a
        INNER JOIN categorie c ON c.id = a.categorie_id
        WHERE a.createur_id = :membre
        ORDER BY a.date_activite DESC";
$requete = $pdo->prepare($sql);
$requete->execute(["membre" => $_SESSION["membre_id"]]);
$activites = $requete->fetchAll(PDO::FETCH_ASSOC);

$titrePage = "Mes activités";
require __DIR__ . "/../../src/inclusions/entete.php";
?>
<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Mes activités</h1>
        <a class="btn btn-primary" href="creer_activite.php">Proposer une activité</a>
    </div>
    <?php if (empty($activites)): ?>
        <p class="alert alert-info">Vous n'organisez aucune activité pour le moment.</p>
    <?php else: ?>
        <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Activité</th>
                    <th>Catégorie</th>
                    <th>Date</th>
                    <th>Inscrits</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($activites as $activite):
                $modifiable = ($activite["etat"] === "ouverte" && (int) $activite["passee"] === 0);
                ?>
                <tr>
                    <td><a href="activites.php?id=<?= (int) $activite["id"] ?>"><?= h($activite["titre"]) ?></a></td>
                    <td><?= h($activite["categorie"]) ?></td>
                    <td><?= h(date("d/m/Y H\hi", strtotime($activite["date_activite"]))) ?></td>
                    <td><?= (int) $activite["nb_inscrits"] ?> / <?= (int) $activite["capacite"] ?></td>
                    <td>
                        <?php if ($activite["etat"] !== "ouverte"): ?>
                            <span class="badge text-bg-danger">Annulée</span>
                        <?php elseif ((int) $activite["passee"] === 1): ?>
                            <span class="badge text-bg-secondary">Terminée</span>
                        <?php else: ?>
                            <span class="badge text-bg-success">Ouverte</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-outline-primary btn-sm" href="inscrits_activite.php?id=<?= (int) $activite["id"] ?>">Inscrits</a>
                            <?php if ($modifiable): ?>
                                <a class="btn btn-outline-secondary btn-sm" href="modifier_activite.php?id=<?= (int) $activite["id"] ?>">Modifier</a>
                                <form method="post" action="../../src/traitements/traitement_annuler_activite.php" class="m-0">
                                    <input type="hidden" name="id_activite" value="<?= (int) $activite["id"] ?>">
                                    <button class="btn btn-outline-danger btn-sm" type="submit">Annuler l'activité</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . "/../../src/inclusions/pied.php"; ?>
