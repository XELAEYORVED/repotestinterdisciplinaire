<?php $titre = 'Tableau de bord'; ?>
<?php ob_start(); // on capture le HTML de la page… ?>
<h1>Tableau de bord</h1>

<div class="tuiles">
    <a class="tuile" href="index.php?action=employes">
        <strong><?= e($nbEmployes) ?></strong> employés
    </a>
    <a class="tuile" href="index.php?action=produits">
        <strong><?= e($nbProduits) ?></strong> produits
    </a>
    <a class="tuile <?= $nbRupture > 0 ? 'alerte' : '' ?>" href="index.php?action=produits">
        <strong><?= e($nbRupture) ?></strong> en rupture de stock
    </a>
</div>
<?php $contenu = ob_get_clean(); // …puis on l'insère dans le gabarit ?>
<?php require __DIR__ . '/gabarit.php'; ?>
