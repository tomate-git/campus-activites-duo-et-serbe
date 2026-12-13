<?php
// Session et aides communes aux pages de compte.
// À inclure AVANT tout affichage HTML (session_start et redirections).

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estConnecte(): bool
{
    return isset($_SESSION['compte_id']);
}

// Redirige vers la connexion si le membre n'est pas connecté (pages protégées).
function exigerConnexion(): void
{
    if (!estConnecte()) {
        $_SESSION['flash'] = ['type' => 'warning', 'texte' => 'Connectez-vous pour accéder à cette page.'];
        header('Location: FormulaireConnexion.php');
        exit;
    }
}

// Nombre de caractères (UTF-8), sans dépendre de l'extension mbstring.
function longueur(string $texte): int
{
    return function_exists('mb_strlen') ? mb_strlen($texte, 'UTF-8') : (int) preg_match_all('/./su', $texte);
}

function echapper($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Message affiché une seule fois (après une redirection).
function lireFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// Jeton anti-CSRF pour les formulaires POST.
function jetonCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function jetonCsrfValide(?string $jeton): bool
{
    return is_string($jeton) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $jeton);
}
