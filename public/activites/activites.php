<?php
session_start();
require_once __DIR__ . '/../../src/bdd/connexion.php';
$pdo = connecterBase();

// passee = 1 si la date est dépassée (horloge de MySQL, comme NOW() du catalogue)
$baseSql = "SELECT a.id, a.titre, a.description, a.date_activite, a.lieu, a.capacite, a.etat, a.createur_id,
                   (a.date_activite < NOW()) AS passee,
                   c.nom AS categorie, o.prenom AS organisateur,
                   (SELECT COUNT(*) FROM inscription i WHERE i.activite_id = a.id) AS nb_inscrits
            FROM activite a
            INNER JOIN categorie c ON c.id = a.categorie_id
            INNER JOIN compte o ON o.id = a.createur_id";

$activites = [];
$activite = null;
$erreur = null;
$categories = [];
$categorieChoisie = 0;
$dejaInscrit = false;
$modeFiche = isset($_GET['id']);

if ($modeFiche) {
    // Fiche d'une activité : validation de l'identifiant puis requête préparée
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false || $id === null) {
        http_response_code(400);
        $erreur = "Identifiant d'activité invalide.";
    } else {
        $requete = $pdo->prepare($baseSql . " WHERE a.id = :id");
        $requete->execute(['id' => $id]);
        $activite = $requete->fetch(PDO::FETCH_ASSOC);
        if (!$activite) {
            http_response_code(404);
            $erreur = "Cette activité est introuvable.";
        }
    }
    // Le membre connecté est-il déjà inscrit à cette activité ?
    if ($activite && isset($_SESSION["membre_id"])) {
        $requete = $pdo->prepare("SELECT id FROM inscription WHERE compte_id = :membre AND activite_id = :activite");
        $requete->execute(["membre" => $_SESSION["membre_id"], "activite" => $activite["id"]]);
        $dejaInscrit = ($requete->fetch(PDO::FETCH_ASSOC) !== false);
    }
    $titrePage = $activite ? $activite['titre'] : 'Activité';
} else {
    // Filtre par catégorie : paramètre GET validé, 0 = toutes les catégories
    if (isset($_GET["categorie"]) && is_string($_GET["categorie"])) {
        $valeur = filter_var($_GET["categorie"], FILTER_VALIDATE_INT);
        if ($valeur !== false && $valeur > 0) {
            $categorieChoisie = $valeur;
        }
    }
    $categories = $pdo->query("SELECT id, nom FROM categorie ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

    // Catalogue : activités à venir, de la plus proche à la plus lointaine
    if ($categorieChoisie > 0) {
        $requete = $pdo->prepare($baseSql . " WHERE a.date_activite >= NOW() AND a.categorie_id = :categorie
                                              ORDER BY a.date_activite ASC");
        $requete->execute(["categorie" => $categorieChoisie]);
    } else {
        $requete = $pdo->query($baseSql . " WHERE a.date_activite >= NOW() ORDER BY a.date_activite ASC");
    }
    $activites = $requete->fetchAll(PDO::FETCH_ASSOC);
    $titrePage = 'Catalogue';
}

require __DIR__ . '/../../src/inclusions/entete.php';
?>
<main class="container py-5 catalogue">
<?php if ($modeFiche): ?>
    <?php if ($erreur): ?>
        <p class="alert alert-danger"><?= h($erreur) ?></p>
    <?php else:
        $places = max(0, $activite['capacite'] - $activite['nb_inscrits']);
        $ouverte = ($activite['etat'] === 'ouverte');
        $passee = ((int) $activite['passee'] === 1);
        $estOrganisateur = isset($_SESSION["membre_id"]) && (int) $_SESSION["membre_id"] === (int) $activite['createur_id'];
        ?>
        <p class="eyebrow"><?= h($activite['categorie']) ?></p>
        <h1>
            <?= h($activite['titre']) ?>
            <?php if (!$ouverte): ?><span class="badge text-bg-danger fs-6">Annulée</span><?php endif; ?>
        </h1>
        <p class="lead"><?= h($activite['description']) ?></p>
        <ul class="list-unstyled">
            <li><strong>Date :</strong> <?= h(date("d/m/Y à H\hi", strtotime($activite['date_activite']))) ?></li>
            <li><strong>Lieu :</strong> <?= h($activite['lieu']) ?></li>
            <li><strong>Organisateur :</strong> <?= h($activite['organisateur']) ?></li>
            <li><strong>Places restantes :</strong> <?= $places ?> / <?= (int) $activite['capacite'] ?></li>
        </ul>

        <?php if (!$ouverte): ?>
            <p class="alert alert-danger">Cette activité est annulée : elle n'accepte plus d'inscription.</p>
        <?php elseif ($passee): ?>
            <p class="alert alert-secondary">Cette activité est terminée.</p>
        <?php endif; ?>

        <?php if ($estOrganisateur): ?>
            <p class="alert alert-info">Vous organisez cette activité.</p>
            <a class="btn btn-outline-primary btn-sm" href="inscrits_activite.php?id=<?= (int) $activite['id'] ?>">Voir les inscrits</a>
            <?php if ($ouverte && !$passee): ?>
                <a class="btn btn-outline-secondary btn-sm" href="modifier_activite.php?id=<?= (int) $activite['id'] ?>">Modifier</a>
            <?php endif; ?>
        <?php elseif (!isset($_SESSION["membre_id"])): ?>
            <?php if ($ouverte && !$passee): ?>
                <p><a href="../auth/FormulaireConnexion.php">Connectez-vous</a> pour vous inscrire à cette activité.</p>
            <?php endif; ?>
        <?php elseif ($dejaInscrit): ?>
            <p class="alert alert-success">Vous êtes inscrit à cette activité.</p>
            <?php if ($ouverte && !$passee): ?>
                <form method="post" action="../../src/traitements/traitement_desistement.php">
                    <input type="hidden" name="id_activite" value="<?= (int) $activite['id'] ?>">
                    <button class="btn btn-outline-danger btn-sm" type="submit">Se désister</button>
                </form>
            <?php endif; ?>
        <?php elseif ($ouverte && !$passee): ?>
            <?php if ($places > 0): ?>
                <form method="post" action="../../src/traitements/traitement_participer.php">
                    <input type="hidden" name="id_activite" value="<?= (int) $activite['id'] ?>">
                    <button class="btn btn-primary" type="submit">S'inscrire à cette activité</button>
                </form>
            <?php else: ?>
                <p class="alert alert-warning">Cette activité est complète.</p>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>
    <p class="mt-4"><a href="activites.php">&larr; Retour au catalogue</a></p>
<?php else: ?>
    <h1 class="mb-4">Catalogue des activités</h1>

    <form class="row g-2 mb-4" method="get" action="activites.php">
        <div class="col-auto">
            <label class="col-form-label" for="categorie">Catégorie</label>
        </div>
        <div class="col-auto">
            <select class="form-select" name="categorie" id="categorie">
                <option value="0">Toutes</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= (int) $categorie['id'] ?>"<?= ((int) $categorie['id'] === $categorieChoisie) ? ' selected' : '' ?>>
                        <?= h($categorie['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit">Filtrer</button>
        </div>
    </form>

    <?php if (empty($activites)): ?>
        <p class="alert alert-info">Aucune activité à venir<?= $categorieChoisie > 0 ? ' dans cette catégorie' : '' ?> pour le moment.</p>
    <?php else: ?>
        <?php foreach ($activites as $a):
            $places = max(0, $a['capacite'] - $a['nb_inscrits']);
            ?>
            <article class="card">
                <div class="card-body">
                    <p class="eyebrow mb-1"><?= h($a['categorie']) ?></p>
                    <h2 class="h5">
                        <?= h($a['titre']) ?>
                        <?php if ($a['etat'] !== 'ouverte'): ?>
                            <span class="badge text-bg-danger">Annulée</span>
                        <?php elseif ($places === 0): ?>
                            <span class="badge text-bg-warning">Complet</span>
                        <?php endif; ?>
                    </h2>
                    <p><?= h($a['description']) ?></p>
                    <p class="mb-2"><?= h(date("d/m/Y à H\hi", strtotime($a['date_activite']))) ?> · <?= h($a['lieu']) ?> · <?= $places ?> place(s) restante(s)</p>
                    <a class="btn btn-primary btn-sm" href="activites.php?id=<?= (int) $a['id'] ?>">Voir la fiche</a>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
<?php endif; ?>
</main>
<?php require __DIR__ . '/../../src/inclusions/pied.php'; ?>
