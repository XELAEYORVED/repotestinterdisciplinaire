<?php $titre = 'Employés'; ?>
<?php ob_start(); // on capture le HTML de la page… ?>
<div class="entete">
    <h1>Employés</h1>
    <?php if ($estAdmin): ?>
        <a class="bouton" href="index.php?action=employe_creer">+ Ajouter</a>
    <?php endif; ?>
</div>

<table>
    <thead>
        <tr>
            <th>Nom</th><th>Poste</th><th>Service</th><th>E-mail</th><th>Embauché le</th>
            <?php if ($estAdmin): ?><th></th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($employes as $employe): ?>
        <tr>
            <td><?= e($employe['prenom'] . ' ' . $employe['nom']) ?></td>
            <td><?= e($employe['poste']) ?></td>
            <td><?= e($employe['service']) ?></td>
            <td><?= e($employe['email']) ?></td>
            <td><?= dateFr($employe['date_embauche']) ?></td>
            <?php if ($estAdmin): ?>
                <td class="actions">
                    <a href="index.php?action=employe_modifier&amp;id=<?= e($employe['id']) ?>">Modifier</a>
                    <!-- Suppression = formulaire POST (+ jeton CSRF), jamais un simple lien -->
                    <form method="post" action="index.php?action=employe_supprimer" class="inline"
                          onsubmit="return confirm('Supprimer cet employé ?');">
                        <?= champCsrf($jetonCsrf) ?>
                        <input type="hidden" name="id" value="<?= e($employe['id']) ?>">
                        <button type="submit" class="lien danger">Supprimer</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php if ($employes === []): ?>
    <p>Aucun employé pour le moment.</p>
<?php endif; ?>
<?php $contenu = ob_get_clean(); // …puis on l'insère dans le gabarit ?>
<?php require __DIR__ . '/../gabarit.php'; ?>
