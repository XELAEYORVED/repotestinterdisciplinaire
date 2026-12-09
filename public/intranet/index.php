<?php
// =============================================================
//  CONTRÔLEUR FRONTAL de l'intranet : point d'entrée unique
//  Sur le serveur, la racine du site intranet = ce dossier (public/intranet).
// =============================================================
declare(strict_types=1);

require __DIR__ . '/../../controleur/intranet.php';

demarrerSession();

try {
    $action = $_GET['action'] ?? 'accueil';

    // ROUTAGE : on appelle la fonction du contrôleur qui correspond à l'action
    switch ($action) {
        case 'accueil':
            accueil();
            break;
        case 'login':
            login();
            break;
        case 'logout':
            logout();
            break;

        case 'employes':
            listeEmployes();
            break;
        case 'employe_creer':
            creerEmploye();
            break;
        case 'employe_modifier':
            modifierEmploye(getEntier($_GET, 'id'));
            break;
        case 'employe_supprimer':
            exigerPostValide();
            supprimerEmploye(getEntier($_POST, 'id'));
            break;

        case 'produits':
            listeProduits();
            break;
        case 'produit_creer':
            creerProduit();
            break;
        case 'produit_modifier':
            modifierProduit(getEntier($_GET, 'id'));
            break;
        case 'produit_supprimer':
            exigerPostValide();
            supprimerProduit(getEntier($_POST, 'id'));
            break;

        default:
            throw new Exception("Action non valide : $action", 404);
    }
} catch (Throwable $e) {
    afficherErreur($e, 'intranet');
}
