<?php $titre = 'Connexion'; ?>
<?php ob_start(); // on capture le HTML de la page… ?>
<section class="carte etroite">
    <h1>Connexion</h1>
    <p class="aide">Utilise ton identifiant Windows (compte du domaine).</p>

    <?php if ($erreur !== null): ?>
        <p class="erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="index.php?action=login">
        <?= champCsrf($jetonCsrf) ?>
        <label for="login">Identifiant</label>
        <input id="login" name="login" value="<?= e($login) ?>" autocomplete="username" required autofocus>

        <label for="mot_de_passe">Mot de passe</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="current-password" required>

        <button type="submit">Se connecter</button>
    </form>
</section>
<?php $contenu = ob_get_clean(); // …puis on l'insère dans le gabarit ?>
<?php require __DIR__ . '/gabarit.php'; ?>
