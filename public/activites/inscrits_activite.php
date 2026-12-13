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

$requete = $pdo->prepare("SELECT id, titre, capacite, createur_id, etat FROM activite WHERE id = :id");
$requete->execute(["id" => $id]);
$activite = $requete->fetch(PDO::FETCH_ASSOC);
if ($activite === false) {
    header("Location: mes_activites.php?erreur=activite_introuvable");
    exit;
}
// La liste des inscrits (noms et adresses) n'est visible que par l'organisateur
if ((int) $activite["createur_id"] !== (int) $_SESSION["membre_id"]) {
    header("Location: mes_activites.php?erreur=droits");
    exit;
}

$sql = "SELECT c.nom, c.prenom, c.email, i.date_inscription
        FROM inscription i
        INNER JOIN compte c ON c.id = i.compte_id
        WHERE i.activite_id = :id
        ORDER BY i.date_inscription ASC";
$requete = $pdo->prepare($sql);
$requete->execute(["id" => $id]);
$inscrits = $requete->fetchAll(PDO::FETCH_ASSOC);

$titrePage = "Inscrits";
require __DIR__ . "/../../src/inclusions/entete.php";
?>
<main class="container py-5">
    <h1 class="mb-1">Inscrits : <?= h($activite["titre"]) ?></h1>
    <p class="text-muted">
        <?= count($inscrits) ?> / <?= (int) $activite["capacite"] ?> place(s) occupée(s)
        <?php if ($activite["etat"] !== "ouverte"): ?><span class="badge text-bg-danger">Annulée</span><?php endif; ?>
    </p>
    <?php if (empty($inscrits)): ?>
        <p class="alert alert-info">Aucun inscrit pour le moment.</p>
    <?php else: ?>
        <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr><th>Nom</th><th>Prénom</th><th>Adresse électronique</th><th>Inscrit le</th></tr>
            </thead>
            <tbody>
            <?php foreach ($inscrits as $inscrit): ?>
                <tr>
                    <td><?= h($inscrit["nom"]) ?></td>
                    <td><?= h($inscrit["prenom"]) ?></td>
                    <td><?= h($inscrit["email"]) ?></td>
                    <td><?= h(date("d/m/Y H\hi", strtotime($inscrit["date_inscription"]))) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
    <p><a href="mes_activites.php">&larr; Retour à mes activités</a></p>
</main>
<?php require __DIR__ . "/../../src/inclusions/pied.php"; ?>
