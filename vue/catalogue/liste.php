<?php $titre = 'Nos bières'; ?>
<?php ob_start(); // on capture le HTML de la page… ?>
<h1>Nos bières</h1>

<div class="grille">
    <?php foreach ($produits as $produit): ?>
        <article class="carte produit">
            <h2><a href="index.php?action=produit&amp;id=<?= e($produit['id']) ?>"><?= e($produit['nom']) ?></a></h2>
            <p><?= e($produit['description']) ?></p>
            <p class="prix"><?= prixFr($produit['prix']) ?></p>
            <p class="<?= (int) $produit['stock'] === 0 ? 'rupture' : 'dispo' ?>">
                <?= (int) $produit['stock'] === 0 ? 'Bientôt de retour' : 'En stock' ?>
            </p>
        </article>
    <?php endforeach; ?>
</div>
<?php $contenu = ob_get_clean(); // …puis on l'insère dans le gabarit ?>
<?php require __DIR__ . '/../gabarit.php'; ?>
