<?php
session_start();
if (!isset($_SESSION["membre_id"])) {
    header("Location: ../auth/FormulaireConnexion.php?erreur=connexion_requise");
    exit;
}
require_once __DIR__ . "/../../src/bdd/connexion.php";
$pdo = connecterBase();

$sql = "SELECT a.id, a.titre, a.date_activite, a.lieu, a.etat,
               (a.date_activite < NOW()) AS passee,
               c.nom AS categorie, i.date_inscription
        FROM inscription i
        INNER JOIN activite a ON a.id = i.activite_id
        INNER JOIN categorie c ON c.id = a.categorie_id
        WHERE i.compte_id = :membre
        ORDER BY a.date_activite ASC";
$requete = $pdo->prepare($sql);
$requete->execute(["membre" => $_SESSION["membre_id"]]);
$inscriptions = $requete->fetchAll(PDO::FETCH_ASSOC);

$titrePage = "Mes inscriptions";
require __DIR__ . "/../../src/inclusions/entete.php";
?>
<main class="container py-5">
    <h1 class="mb-4">Mes inscriptions</h1>
    <?php if (empty($inscriptions)): ?>
        <p class="alert alert-info">Vous n'êtes inscrit à aucune activité. <a href="activites.php">Consulter le catalogue</a></p>
    <?php else: ?>
        <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Activité</th>
                    <th>Catégorie</th>
                    <th>Date</th>
                    <th>Lieu</th>
                    <th>État</th>
                    <th>Inscrit le</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($inscriptions as $inscription): ?>
                <tr>
                    <td><a href="activites.php?id=<?= (int) $inscription["id"] ?>"><?= h($inscription["titre"]) ?></a></td>
                    <td><?= h($inscription["categorie"]) ?></td>
                    <td><?= h(date("d/m/Y H\hi", strtotime($inscription["date_activite"]))) ?></td>
                    <td><?= h($inscription["lieu"]) ?></td>
                    <td>
                        <?php if ($inscription["etat"] !== "ouverte"): ?>
                            <span class="badge text-bg-danger">Annulée</span>
                        <?php elseif ((int) $inscription["passee"] === 1): ?>
                            <span class="badge text-bg-secondary">Terminée</span>
                        <?php else: ?>
                            <span class="badge text-bg-success">À venir</span>
                        <?php endif; ?>
                    </td>
                    <td><?= h(date("d/m/Y", strtotime($inscription["date_inscription"]))) ?></td>
                    <td>
                        <?php if ($inscription["etat"] === "ouverte" && (int) $inscription["passee"] === 0): ?>
                            <form method="post" action="../../src/traitements/traitement_desistement.php" class="m-0">
                                <input type="hidden" name="id_activite" value="<?= (int) $inscription["id"] ?>">
                                <button class="btn btn-outline-danger btn-sm" type="submit">Se désister</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . "/../../src/inclusions/pied.php"; ?>
