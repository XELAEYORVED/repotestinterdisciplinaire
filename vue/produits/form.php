<?php
$titre = $titrePage;
$erreur = fn (string $champ): string => isset($erreurs[$champ])
    ? '<span class="erreur-champ">' . e($erreurs[$champ]) . '</span>'
    : '';
?>
<?php ob_start(); // on capture le HTML de la page… ?>
<section class="carte">
    <h1><?= e($titrePage) ?></h1>

    <form method="post" action="index.php?action=<?= e($action) ?>">
        <?= champCsrf($jetonCsrf) ?>

        <label for="nom">Nom</label>
        <input id="nom" name="nom" maxlength="80" required value="<?= e($produit['nom']) ?>">
        <?= $erreur('nom') ?>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3" required><?= e($produit['description']) ?></textarea>
        <?= $erreur('description') ?>

        <label for="prix">Prix (€)</label>
        <input id="prix" name="prix" inputmode="decimal" required value="<?= e($produit['prix']) ?>">
        <?= $erreur('prix') ?>

        <label for="stock">Stock</label>
        <input id="stock" name="stock" type="number" min="0" required value="<?= e($produit['stock']) ?>">
        <?= $erreur('stock') ?>

        <label class="case">
            <input type="checkbox" name="publie" value="1" <?= $produit['publie'] ? 'checked' : '' ?>>
            Afficher sur l'extranet
        </label>

        <div class="boutons">
            <button type="submit">Enregistrer</button>
            <a href="index.php?action=produits">Annuler</a>
        </div>
    </form>
</section>
<?php $contenu = ob_get_clean(); // …puis on l'insère dans le gabarit ?>
<?php require __DIR__ . '/../gabarit.php'; ?>
