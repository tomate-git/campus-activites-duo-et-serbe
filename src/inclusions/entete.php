<?php
// Préfixe relatif vers la racine de public/ : "" depuis public/, "../" depuis un sous-dossier.
$racinePublique = realpath(__DIR__ . "/../../public");
$cheminScript = realpath($_SERVER["SCRIPT_FILENAME"]);
$profondeur = substr_count(substr($cheminScript, strlen($racinePublique) + 1), DIRECTORY_SEPARATOR);
$base = str_repeat("../", $profondeur);
// Les messages viennent de codes choisis par l'application (?message=... ou ?erreur=...).
// On n'affiche jamais un texte reçu dans l'URL : seulement celui d'un code connu de ces listes.
$messagesSucces = [
    "inscription_ok"      => "Inscription réussie, vous pouvez vous connecter.",
    "connexion_ok"        => "Connexion réussie.",
    "deconnexion"         => "Vous êtes déconnecté.",
    "participation_ok"    => "Votre inscription à l'activité est enregistrée.",
    "desistement_ok"      => "Votre désistement est enregistré, la place est libérée.",
    "creation_ok"         => "L'activité a été publiée.",
    "modification_ok"     => "L'activité a été modifiée.",
    "annulation_ok"       => "L'activité a été annulée : elle n'accepte plus d'inscription."
];
$messagesErreur = [
    "connexion_requise"      => "Connectez-vous pour accéder à cette page.",
    "identifiants"           => "Identifiants incorrects.",
    "champs_manquants"       => "Le formulaire est incomplet.",
    "donnees_invalides"      => "Les données reçues sont invalides.",
    "champs_vides"           => "Tous les champs sont obligatoires.",
    "champs_trop_longs"      => "Un des champs dépasse la longueur autorisée.",
    "email_invalide"         => "L'adresse électronique n'est pas valide.",
    "email_utilise"          => "Cette adresse électronique est déjà utilisée.",
    "mdp_court"              => "Le mot de passe doit contenir au moins 8 caractères.",
    "confirmation"           => "La confirmation ne correspond pas au mot de passe.",
    "inscription_impossible" => "L'inscription a échoué, veuillez réessayer.",
    "capacite_invalide"      => "La capacité doit être un nombre entier entre 1 et 1000.",
    "categorie_invalide"     => "Cette catégorie n'existe pas.",
    "date_invalide"          => "La date n'est pas valide.",
    "date_passee"            => "La date de l'activité doit être dans le futur.",
    "capacite_insuffisante"  => "La capacité ne peut pas être inférieure au nombre d'inscrits.",
    "activite_introuvable"   => "Cette activité est introuvable.",
    "droits"                 => "Vous ne pouvez agir que sur les activités que vous organisez.",
    "non_modifiable"         => "Seule une activité à venir et ouverte peut être modifiée ou annulée.",
    "organisateur"           => "Vous organisez cette activité : vous ne pouvez pas vous y inscrire.",
    "deja_inscrit"           => "Vous êtes déjà inscrit à cette activité.",
    "activite_complete"      => "Cette activité est complète.",
    "activite_passee"        => "Cette activité est terminée.",
    "activite_annulee"       => "Cette activité est annulée.",
    "participation_impossible" => "L'inscription à l'activité a échoué, veuillez réessayer.",
    "desistement_impossible" => "Vous ne pouvez pas vous désister de cette activité."
];

$texteSucces = null;
$texteErreur = null;
if (isset($_GET["message"]) && is_string($_GET["message"])) {
    if (isset($messagesSucces[$_GET["message"]])) {
        $texteSucces = $messagesSucces[$_GET["message"]];
    }
}
if (isset($_GET["erreur"]) && is_string($_GET["erreur"])) {
    if (isset($messagesErreur[$_GET["erreur"]])) {
        $texteErreur = $messagesErreur[$_GET["erreur"]];
    }
}

// Encodage pour l'affichage dans le HTML (htmlspecialchars du cours, écrit une seule fois).
function h($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, "UTF-8");
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titrePage) ?> | Campus activités</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <nav class="container site-nav" aria-label="Navigation principale">
        <span class="d-flex flex-wrap align-items-center gap-3">
            <a class="brand" href="<?= $base ?>index.php">Campus activités</a>
            <a href="<?= $base ?>activites/activites.php">Catalogue</a>
            <?php if (isset($_SESSION["membre_id"])): ?>
                <a href="<?= $base ?>activites/mes_inscriptions.php">Mes inscriptions</a>
                <a href="<?= $base ?>activites/mes_activites.php">Mes activités</a>
                <a href="<?= $base ?>activites/creer_activite.php">Proposer une activité</a>
            <?php endif; ?>
        </span>
        <span class="d-flex flex-wrap align-items-center gap-3">
            <?php if (isset($_SESSION["membre_id"])): ?>
                <span>Bonjour <?= h($_SESSION["prenom"]) ?></span>
                <a href="<?= $base ?>auth/deconnexion.php">Se déconnecter</a>
            <?php else: ?>
                <a href="<?= $base ?>auth/FormulaireConnexion.php">Connexion</a>
                <a class="btn btn-primary btn-sm" href="<?= $base ?>auth/FormulaireInscription.php">Inscription</a>
            <?php endif; ?>
        </span>
    </nav>
</header>
<?php if ($texteSucces !== null): ?>
    <div class="container mt-3"><div class="alert alert-success mb-0" role="status"><?= h($texteSucces) ?></div></div>
<?php endif; ?>
<?php if ($texteErreur !== null): ?>
    <div class="container mt-3"><div class="alert alert-danger mb-0" role="alert"><?= h($texteErreur) ?></div></div>
<?php endif; ?>
