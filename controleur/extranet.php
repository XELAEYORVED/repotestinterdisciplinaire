<?php
// =============================================================
//  CONTRÔLEUR de l'extranet : site public, sans login, lecture seule
// =============================================================
declare(strict_types=1);

require_once __DIR__ . '/outils.php';
require_once __DIR__ . '/../modele/ProduitModel.php';

function catalogue(): void
{
    afficherVue('catalogue/liste', ['produits' => (new ProduitModel())->publies()], 'extranet');
}

function ficheProduit(int $id): void
{
    // true : un produit non publié reste invisible, même en devinant son id dans l'URL
    afficherVue('catalogue/produit', ['produit' => (new ProduitModel())->trouver($id, true)], 'extranet');
}
