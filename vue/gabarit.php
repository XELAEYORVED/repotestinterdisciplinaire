<?php
// Gabarit commun à toutes les pages.
// Reçoit : $titre et $contenu (de la vue), et du contrôleur : $espace,
// $utilisateur (ou null), $estAdmin, $flash (message ou null).
// Il n'accède JAMAIS lui-même à la session ni à la base : c'est le rôle du contrôleur.
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title><?= e($titre !== '' ? "$titre · " : '') ?><?= $espace === 'intranet' ? 'Intranet' : 'Brasserie Les 3 Fûts' ?></title>
</head>
<body class="<?= e($espace) ?>">
<header>
    <a class="logo" href="index.php"><?= $espace === 'intranet' ? '🍺 Intranet' : '🍺 Brasserie Les 3 Fûts' ?></a>

    <?php if ($espace === 'intranet' && $utilisateur !== null): ?>
        <nav>
            <a href="index.php">Tableau de bord</a>
            <a href="index.php?action=employes">Employés</a>
            <a href="index.php?action=produits">Produits</a>
        </nav>
        <div class="compte">
            <?= e($utilisateur['nom']) ?>
            <span class="badge"><?= e($utilisateur['role']) ?></span>
            <form method="post" action="index.php?action=logout" class="inline">
                <?= champCsrf($jetonCsrf) ?>
                <button type="submit" class="lien">Se déconnecter</button>
            </form>
        </div>
    <?php elseif ($espace === 'extranet'): ?>
        <nav><a href="index.php">Nos bières</a></nav>
    <?php endif; ?>
</header>

<main>
    <?php if ($flash !== null): ?>
        <p class="flash"><?= e($flash) ?></p>
    <?php endif; ?>

    <?= $contenu /* pas d'échappement : c'est du HTML produit par un template, déjà échappé */ ?>
</main>

<footer>Projet d'entraînement · PHP MVC</footer>
</body>
</html>
