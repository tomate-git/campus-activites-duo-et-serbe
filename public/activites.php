<?php
require_once __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

$baseSql = "SELECT a.id, a.titre, a.description, a.date_activite, a.lieu, a.capacite,
                   c.nom AS categorie,
                   (SELECT COUNT(*) FROM inscription i WHERE i.activite_id = a.id) AS nb_inscrits
            FROM activite a
            INNER JOIN categorie c ON c.id = a.categorie_id";

$activites = [];
$activite = null;
$erreur = null;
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
        $activite = $requete->fetch();
        if (!$activite) {
            http_response_code(404);
            $erreur = "Cette activité est introuvable.";
        }
    }
    $titrePage = $activite ? $activite['titre'] : 'Activité';
} else {
    // Catalogue : activités à venir, de la plus proche à la plus lointaine
    $activites = $pdo->query($baseSql . " WHERE a.date_activite >= NOW() ORDER BY a.date_activite ASC")->fetchAll();
    $titrePage = 'Catalogue';
}

function h($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

require __DIR__ . '/../src/inclusions/entete.php';
?>
<main class="container py-5 catalogue">
<?php if ($modeFiche): ?>
    <?php if ($erreur): ?>
        <p class="alert alert-danger"><?= h($erreur) ?></p>
    <?php else:
        $places = max(0, $activite['capacite'] - $activite['nb_inscrits']);
        $date = new DateTime($activite['date_activite']);
        ?>
        <p class="eyebrow"><?= h($activite['categorie']) ?></p>
        <h1><?= h($activite['titre']) ?></h1>
        <p class="lead"><?= h($activite['description']) ?></p>
        <ul class="list-unstyled">
            <li><strong>Date :</strong> <?= $date->format('d/m/Y à H\hi') ?></li>
            <li><strong>Lieu :</strong> <?= h($activite['lieu']) ?></li>
            <li><strong>Places restantes :</strong> <?= $places ?> / <?= (int) $activite['capacite'] ?></li>
        </ul>
    <?php endif; ?>
    <a href="activites.php">&larr; Retour au catalogue</a>
<?php else: ?>
    <h1 class="mb-4">Catalogue des activités</h1>
    <?php if (empty($activites)): ?>
        <p class="alert alert-info">Aucune activité à venir pour le moment.</p>
    <?php else: ?>
        <?php foreach ($activites as $a):
            $places = max(0, $a['capacite'] - $a['nb_inscrits']);
            $date = new DateTime($a['date_activite']);
            ?>
            <article class="card">
                <div class="card-body">
                    <p class="eyebrow mb-1"><?= h($a['categorie']) ?></p>
                    <h2 class="h5"><?= h($a['titre']) ?></h2>
                    <p><?= h($a['description']) ?></p>
                    <p class="mb-2"><?= $date->format('d/m/Y à H\hi') ?> · <?= h($a['lieu']) ?> · <?= $places ?> place(s) restante(s)</p>
                    <a class="btn btn-primary btn-sm" href="activites.php?id=<?= (int) $a['id'] ?>">Voir la fiche</a>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
<?php endif; ?>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
