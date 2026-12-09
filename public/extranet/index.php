<?php
// =============================================================
//  CONTRÔLEUR FRONTAL de l'extranet (site public, sans login)
//  Il partage modele/, controleur/outils.php et vue/ avec l'intranet.
// =============================================================
declare(strict_types=1);

require __DIR__ . '/../../controleur/extranet.php';

demarrerSession(); // pour le jeton CSRF et les messages ; aucun login ici

try {
    $action = $_GET['action'] ?? 'catalogue';

    switch ($action) {
        case 'catalogue':
            catalogue();
            break;
        case 'produit':
            ficheProduit(getEntier($_GET, 'id'));
            break;
        default:
            throw new Exception("Page introuvable.", 404);
    }
} catch (Throwable $e) {
    afficherErreur($e, 'extranet');
}
