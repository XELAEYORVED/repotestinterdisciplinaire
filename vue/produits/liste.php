<?php $titre = 'Produits'; ?>
<?php ob_start(); // on capture le HTML de la page… ?>
<div class="entete">
    <h1>Produits</h1>
    <?php if ($estAdmin): ?>
        <a class="bouton" href="index.php?action=produit_creer">+ Ajouter</a>
    <?php endif; ?>
</div>

<table>
    <thead>
        <tr>
            <th>Nom</th><th>Prix</th><th>Stock</th><th>Sur l'extranet</th>
            <?php if ($estAdmin): ?><th></th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($produits as $produit): ?>
        <tr>
            <td><?= e($produit['nom']) ?></td>
            <td><?= prixFr($produit['prix']) ?></td>
            <td class="<?= (int) $produit['stock'] === 0 ? 'rupture' : '' ?>">
                <?= (int) $produit['stock'] === 0 ? 'Rupture' : e($produit['stock']) ?>
            </td>
            <td><?= $produit['publie'] ? 'Oui' : 'Non' ?></td>
            <?php if ($estAdmin): ?>
                <td class="actions">
                    <a href="index.php?action=produit_modifier&amp;id=<?= e($produit['id']) ?>">Modifier</a>
                    <form method="post" action="index.php?action=produit_supprimer" class="inline"
                          onsubmit="return confirm('Supprimer ce produit ?');">
                        <?= champCsrf($jetonCsrf) ?>
                        <input type="hidden" name="id" value="<?= e($produit['id']) ?>">
                        <button type="submit" class="lien danger">Supprimer</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php $contenu = ob_get_clean(); // …puis on l'insère dans le gabarit ?>
<?php require __DIR__ . '/../gabarit.php'; ?>
