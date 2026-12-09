<?php $titre = $produit['nom']; ?>
<?php ob_start(); // on capture le HTML de la page… ?>
<article class="carte">
    <h1><?= e($produit['nom']) ?></h1>
    <p><?= e($produit['description']) ?></p>
    <p class="prix"><?= prixFr($produit['prix']) ?></p>
    <p class="<?= (int) $produit['stock'] === 0 ? 'rupture' : 'dispo' ?>">
        <?= (int) $produit['stock'] === 0 ? 'Bientôt de retour' : 'En stock' ?>
    </p>
    <p><a href="index.php">← Toutes nos bières</a></p>
</article>
<?php $contenu = ob_get_clean(); // …puis on l'insère dans le gabarit ?>
<?php require __DIR__ . '/../gabarit.php'; ?>
