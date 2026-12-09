<?php
// =============================================================
//  CONTRÔLEUR de l'intranet : une fonction par action
//  Il reçoit la demande, appelle les MODÈLES (objets), choisit la VUE.
// =============================================================
declare(strict_types=1);

require_once __DIR__ . '/outils.php';
require_once __DIR__ . '/authentification.php';
require_once __DIR__ . '/../modele/EmployeModel.php';
require_once __DIR__ . '/../modele/ProduitModel.php';
require_once __DIR__ . '/../modele/ServiceModel.php';

// ---------------------------------------------------------------------------
//  Accueil et connexion
// ---------------------------------------------------------------------------

function accueil(): void
{
    exigerConnexion();
    $produits = new ProduitModel();
    afficherVue('accueil', [
        'nbEmployes' => (new EmployeModel())->compter(),
        'nbProduits' => $produits->compter(),
        'nbRupture'  => $produits->compterEnRupture(),
    ]);
}

// GET : affiche le formulaire · POST : vérifie les identifiants
function login(): void
{
    if (utilisateurConnecte() !== null) {
        rediriger('index.php');
    }
    $erreur = null;
    $login  = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $login = trim($_POST['login'] ?? '');
        $mdp   = $_POST['mot_de_passe'] ?? '';

        if (!hash_equals(jetonCsrf(), (string) ($_POST['csrf'] ?? ''))) {
            $erreur = 'Formulaire expiré, réessaie.';
        } elseif ($login === '' || $mdp === '') {
            $erreur = 'Identifiant et mot de passe obligatoires.';
        } else {
            $utilisateur = authentifier($login, $mdp);
            if ($utilisateur !== null) {
                session_regenerate_id(true);           // contre la fixation de session
                $_SESSION['utilisateur'] = $utilisateur;
                rediriger('index.php', 'Bienvenue, ' . $utilisateur['nom'] . ' !');
            }
            $erreur = 'Identifiant ou mot de passe incorrect.'; // volontairement vague
        }
    }
    afficherVue('login', ['erreur' => $erreur, 'login' => $login]);
}

function logout(): void
{
    exigerPostValide();
    $_SESSION = [];
    session_destroy();
    demarrerSession();
    rediriger('index.php?action=login', 'Tu es déconnecté.');
}

// ---------------------------------------------------------------------------
//  Employés (CRUD) — consultation : tout connecté · modification : admin
// ---------------------------------------------------------------------------

function listeEmployes(): void
{
    exigerConnexion();
    afficherVue('employes/liste', ['employes' => (new EmployeModel())->tous()]);
}

function creerEmploye(): void
{
    exigerAdmin();
    $employe = ['nom' => '', 'prenom' => '', 'email' => '', 'poste' => '', 'date_embauche' => '', 'service_id' => ''];
    $erreurs = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        exigerPostValide();
        $employe = lireFormulaireEmploye();
        $erreurs = validerEmploye($employe);
        if ($erreurs === []) {
            (new EmployeModel())->creer($employe);
            rediriger('index.php?action=employes', 'Employé ajouté.');
        }
    }
    afficherVue('employes/form', [
        'titrePage' => 'Ajouter un employé', 'action' => 'employe_creer',
        'employe' => $employe, 'erreurs' => $erreurs, 'services' => (new ServiceModel())->tous(),
    ]);
}

function modifierEmploye(int $id): void
{
    exigerAdmin();
    $modele  = new EmployeModel();
    $employe = $modele->trouver($id);       // exception 404 si l'id n'existe pas
    $erreurs = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        exigerPostValide();
        $employe = lireFormulaireEmploye();
        $erreurs = validerEmploye($employe, $id);
        if ($erreurs === []) {
            $modele->modifier($id, $employe);
            rediriger('index.php?action=employes', 'Employé modifié.');
        }
    }
    afficherVue('employes/form', [
        'titrePage' => 'Modifier un employé', 'action' => "employe_modifier&id=$id",
        'employe' => $employe, 'erreurs' => $erreurs, 'services' => (new ServiceModel())->tous(),
    ]);
}

function supprimerEmploye(int $id): void
{
    exigerAdmin();
    exigerPostValide();                     // jamais de suppression par un simple lien GET
    $modele = new EmployeModel();
    $modele->trouver($id);                  // vérifie qu'il existe
    $modele->supprimer($id);
    rediriger('index.php?action=employes', 'Employé supprimé.');
}

function lireFormulaireEmploye(): array
{
    return [
        'nom'           => trim($_POST['nom'] ?? ''),
        'prenom'        => trim($_POST['prenom'] ?? ''),
        'email'         => trim($_POST['email'] ?? ''),
        'poste'         => trim($_POST['poste'] ?? ''),
        'date_embauche' => trim($_POST['date_embauche'] ?? ''),
        'service_id'    => filter_var($_POST['service_id'] ?? null, FILTER_VALIDATE_INT) ?: 0,
    ];
}

// Validation CÔTÉ SERVEUR : « required » dans le HTML ne suffit pas
function validerEmploye(array $d, ?int $id = null): array
{
    $erreurs = [];
    foreach (['nom', 'prenom', 'poste'] as $champ) {
        if ($d[$champ] === '' || mb_strlen($d[$champ]) > 50) {
            $erreurs[$champ] = 'Obligatoire, 50 caractères maximum.';
        }
    }
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'Adresse e-mail non valide.';
    } elseif ((new EmployeModel())->emailPris($d['email'], $id)) {
        $erreurs['email'] = 'Cette adresse est déjà utilisée.';
    }
    $date = DateTime::createFromFormat('Y-m-d', $d['date_embauche']);
    if ($date === false || $date->format('Y-m-d') !== $d['date_embauche']) {
        $erreurs['date_embauche'] = 'Date non valide.';
    } elseif ($date > new DateTime()) {
        $erreurs['date_embauche'] = "La date d'embauche ne peut pas être dans le futur.";
    }
    if (!(new ServiceModel())->existe((int) $d['service_id'])) {
        $erreurs['service_id'] = 'Choisis un service.';
    }
    return $erreurs;
}

// ---------------------------------------------------------------------------
//  Produits (CRUD) — même structure que les employés
// ---------------------------------------------------------------------------

function listeProduits(): void
{
    exigerConnexion();
    afficherVue('produits/liste', ['produits' => (new ProduitModel())->tous()]);
}

function creerProduit(): void
{
    exigerAdmin();
    $produit = ['nom' => '', 'description' => '', 'prix' => '', 'stock' => '0', 'publie' => 0];
    $erreurs = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        exigerPostValide();
        $produit = lireFormulaireProduit();
        $erreurs = validerProduit($produit);
        if ($erreurs === []) {
            (new ProduitModel())->creer($produit);
            rediriger('index.php?action=produits', 'Produit ajouté.');
        }
    }
    afficherVue('produits/form', [
        'titrePage' => 'Ajouter un produit', 'action' => 'produit_creer',
        'produit' => $produit, 'erreurs' => $erreurs,
    ]);
}

function modifierProduit(int $id): void
{
    exigerAdmin();
    $modele  = new ProduitModel();
    $produit = $modele->trouver($id);
    $erreurs = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        exigerPostValide();
        $produit = lireFormulaireProduit();
        $erreurs = validerProduit($produit);
        if ($erreurs === []) {
            $modele->modifier($id, $produit);
            rediriger('index.php?action=produits', 'Produit modifié.');
        }
    }
    afficherVue('produits/form', [
        'titrePage' => 'Modifier un produit', 'action' => "produit_modifier&id=$id",
        'produit' => $produit, 'erreurs' => $erreurs,
    ]);
}

function supprimerProduit(int $id): void
{
    exigerAdmin();
    exigerPostValide();
    $modele = new ProduitModel();
    $modele->trouver($id);
    $modele->supprimer($id);
    rediriger('index.php?action=produits', 'Produit supprimé.');
}

function lireFormulaireProduit(): array
{
    return [
        'nom'         => trim($_POST['nom'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'prix'        => str_replace(',', '.', trim($_POST['prix'] ?? '')), // accepte 9,50
        'stock'       => trim($_POST['stock'] ?? ''),
        'publie'      => isset($_POST['publie']) ? 1 : 0, // case non cochée = pas envoyée du tout
    ];
}

function validerProduit(array $d): array
{
    $erreurs = [];
    if ($d['nom'] === '' || mb_strlen($d['nom']) > 80) {
        $erreurs['nom'] = 'Obligatoire, 80 caractères maximum.';
    }
    if ($d['description'] === '') {
        $erreurs['description'] = 'Obligatoire.';
    }
    if (filter_var($d['prix'], FILTER_VALIDATE_FLOAT) === false || (float) $d['prix'] < 0) {
        $erreurs['prix'] = 'Prix non valide (ex. 9.50).';
    }
    if (filter_var($d['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $erreurs['stock'] = 'Nombre entier positif.';
    }
    return $erreurs;
}
