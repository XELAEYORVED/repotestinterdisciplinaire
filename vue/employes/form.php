<?php
$titre = $titrePage;

// Petite fonction locale : affiche l'erreur d'un champ s'il y en a une
$erreur = fn (string $champ): string => isset($erreurs[$champ])
    ? '<span class="erreur-champ">' . e($erreurs[$champ]) . '</span>'
    : '';
?>
<?php ob_start(); // on capture le HTML de la page… ?>
<section class="carte">
    <h1><?= e($titrePage) ?></h1>

    <form method="post" action="index.php?action=<?= e($action) ?>">
        <?= champCsrf($jetonCsrf) ?>

        <label for="prenom">Prénom</label>
        <input id="prenom" name="prenom" maxlength="50" required value="<?= e($employe['prenom']) ?>">
        <?= $erreur('prenom') ?>

        <label for="nom">Nom</label>
        <input id="nom" name="nom" maxlength="50" required value="<?= e($employe['nom']) ?>">
        <?= $erreur('nom') ?>

        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" required value="<?= e($employe['email']) ?>">
        <?= $erreur('email') ?>

        <label for="poste">Poste</label>
        <input id="poste" name="poste" maxlength="50" required value="<?= e($employe['poste']) ?>">
        <?= $erreur('poste') ?>

        <label for="date_embauche">Date d'embauche</label>
        <input id="date_embauche" name="date_embauche" type="date" required value="<?= e($employe['date_embauche']) ?>">
        <?= $erreur('date_embauche') ?>

        <label for="service_id">Service</label>
        <select id="service_id" name="service_id" required>
            <option value="">— Choisir —</option>
            <?php foreach ($services as $service): ?>
                <option value="<?= e($service['id']) ?>"
                    <?= (int) $service['id'] === (int) $employe['service_id'] ? 'selected' : '' ?>>
                    <?= e($service['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?= $erreur('service_id') ?>

        <div class="boutons">
            <button type="submit">Enregistrer</button>
            <a href="index.php?action=employes">Annuler</a>
        </div>
    </form>
</section>
<?php $contenu = ob_get_clean(); // …puis on l'insère dans le gabarit ?>
<?php require __DIR__ . '/../gabarit.php'; ?>
