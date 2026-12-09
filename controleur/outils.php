<?php
// =============================================================
//  Fonctions utilitaires partagées par tous les contrôleurs
//  (configuration, session, redirections, CSRF, affichage des vues)
// =============================================================
declare(strict_types=1);

// --- Configuration ---------------------------------------------------------

function config(string $section): mixed
{
    static $config = null; // lu une seule fois
    if ($config === null) {
        $config = require __DIR__ . '/../config/config.php';
    }
    return $config[$section] ?? null;
}

// --- Session ---------------------------------------------------------------

function demarrerSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start([
            'cookie_httponly' => true,   // cookie inaccessible au JavaScript
            'cookie_samesite' => 'Lax',  // limite les attaques CSRF
        ]);
    }
}

function utilisateurConnecte(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

function estAdmin(): bool
{
    return (utilisateurConnecte()['role'] ?? '') === 'admin';
}

// Message affiché une seule fois, après une redirection
function ajouterFlash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function recupererFlash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

// --- Gardes : à appeler en début de fonction de contrôleur ----------------

function exigerConnexion(): void
{
    if (utilisateurConnecte() === null) {
        rediriger('index.php?action=login');
    }
}

function exigerAdmin(): void
{
    exigerConnexion();
    if (!estAdmin()) {
        throw new Exception('Action réservée aux administrateurs.', 403);
    }
}

// --- CSRF : un jeton secret, en session et caché dans chaque formulaire ---

function jetonCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Une action qui MODIFIE des données : uniquement en POST, avec un jeton valide
function exigerPostValide(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Cette action attend un formulaire envoyé en POST.', 405);
    }
    if (!hash_equals(jetonCsrf(), (string) ($_POST['csrf'] ?? ''))) {
        throw new Exception('Formulaire expiré ou invalide, recharge la page.', 400);
    }
}

// --- Navigation ------------------------------------------------------------

// Post/Redirect/Get : après un POST réussi, on redirige (un F5 ne renverra pas le formulaire)
function rediriger(string $url, ?string $message = null): never
{
    if ($message !== null) {
        ajouterFlash($message);
    }
    header('Location: ' . $url);
    exit;
}

// Lit un entier dans $_GET / $_POST, ou lève une exception 400
function getEntier(array $source, string $nom): int
{
    $valeur = filter_var($source[$nom] ?? null, FILTER_VALIDATE_INT);
    if ($valeur === false) {
        throw new Exception("Paramètre « $nom » absent ou non valide.", 400);
    }
    return $valeur;
}

// --- Vues ------------------------------------------------------------------

// Le contrôleur donne à la vue ses données + le contexte commun (utilisateur, rôle, message…)
// La vue n'ira jamais chercher elle-même en session ou en base.
function afficherVue(string $vue, array $donnees = [], string $espace = 'intranet'): void
{
    $donnees += [
        'espace'      => $espace,
        'utilisateur' => utilisateurConnecte(),
        'estAdmin'    => estAdmin(),
        'flash'       => recupererFlash(),
        'jetonCsrf'   => jetonCsrf(),
    ];
    extract($donnees);                              // ['employes' => …] devient $employes
    require __DIR__ . '/../vue/' . $vue . '.php';   // la vue fait ob_start() puis inclut le gabarit
}

// Page d'erreur, avec le bon code HTTP
function afficherErreur(Throwable $e, string $espace): void
{
    $code = $e->getCode();
    if (is_int($code) && $code >= 400 && $code < 500) {
        $message = $e->getMessage();        // erreur « prévue » : message fait pour l'utilisateur
    } else {
        $code = 500;                        // erreur technique : détail dans le log seulement
        error_log((string) $e);
        $message = config('debug') ? $e->getMessage() : 'Une erreur technique est survenue.';
    }
    http_response_code($code);
    afficherVue('erreur', ['message' => $message], $espace);
}

// --- Fonctions d'affichage, utilisées dans les vues ------------------------

// Échappe une valeur avant affichage : protection contre le XSS
function e(string|int|float|null $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// '2026-12-08' → '08/12/2026'
function dateFr(string $date): string
{
    return (new DateTime($date))->format('d/m/Y');
}

// 9.5 → '9,50 €'
function prixFr(string|float $prix): string
{
    return number_format((float) $prix, 2, ',', ' ') . ' €';
}

// Champ caché à mettre dans CHAQUE formulaire POST
function champCsrf(string $jeton): string
{
    return '<input type="hidden" name="csrf" value="' . e($jeton) . '">';
}
