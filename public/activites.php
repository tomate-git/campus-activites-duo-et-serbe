<?php
$titrePage = 'Catalogue';
require __DIR__ . '/../src/bdd/connexion.php';

$activites = $pdo->query('SELECT * FROM activite WHERE date_activite >= NOW() ORDER BY date_activite ASC')->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/../src/inclusions/entete.php';
?>
<main class="container py-5">
    <h1>Catalogue des activités</h1>
    <?php if (empty($activites)): ?>
        <p>Aucune activité à venir pour le moment.</p>
    <?php endif; ?>
    <div class="catalogue row g-3">
        <?php foreach ($activites as $activite): ?>
            <article class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5"><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="mb-0"><strong><?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></strong></p>
                        <p class="mb-0"><?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?> · <?= (int) $activite['capacite'] ?> places</p>
                        <a href="activite.php?id=<?= (int) $activite['id'] ?>">Voir la fiche</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
