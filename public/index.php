<?php
session_start();
$titrePage = 'Accueil';
require __DIR__ . '/../src/inclusions/entete.php';
?>
<main class="container py-5">
    <section class="hero">
        <p class="eyebrow">VIE DU CAMPUS</p>
        <h1>Les activités du campus</h1>
        <p class="lead">Découvrez les ateliers, les rencontres et les événements proposés aux étudiants et a Christian.</p>
        <a class="btn btn-primary" href="activites/activites.php">Consulter le catalogue</a>
    </section>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
