<?php $titre = 'Erreur'; ?>
<?php ob_start(); // on capture le HTML de la page… ?>
<section class="carte">
    <h1>Oups…</h1>
    <p class="erreur"><?= e($message) ?></p>
    <p><a href="index.php">← Retour à l'accueil</a></p>
</section>
<?php $contenu = ob_get_clean(); // …puis on l'insère dans le gabarit ?>
<?php require __DIR__ . '/gabarit.php'; ?>
