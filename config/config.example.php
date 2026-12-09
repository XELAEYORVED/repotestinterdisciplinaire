<?php
// =============================================================
//  Configuration de l'application
//  1. Copie ce fichier en config.php (même dossier)
//  2. Adapte les valeurs à TON environnement
//  config.php n'est JAMAIS mis sur Git (voir .gitignore) : il contient des mots de passe
// =============================================================

return [
    // --- Base de données -------------------------------------------------
    'db' => [
        // MAMP sur Mac : port 8889, utilisateur root / mot de passe root
        // XAMPP / serveur : port 3306 (ou rien), et un utilisateur dédié (voir sql/utilisateur_app.sql)
        'dsn'      => 'mysql:host=localhost;port=8889;dbname=intranet;charset=utf8mb4',
        'user'     => 'root',
        'password' => 'root',
    ],

    // --- Authentification ------------------------------------------------
    'auth' => [
        // 'local' : comptes de la table utilisateur (pour développer sans Active Directory)
        // 'ldap'  : comptes de l'Active Directory (le jour du projet)
        'mode' => 'local',

        // Utilisé seulement en mode 'ldap'
        'ldap_uri'     => 'ldap://192.168.1.42',      // IP (ou nom) du contrôleur de domaine
        'domaine'      => 'entreprise.lan',           // pour l'UPN : login@entreprise.lan
        'base_dn'      => 'DC=entreprise,DC=lan',     // un DC= par morceau du nom de domaine
        'groupe_admin' => 'GG_Direction',             // membres de ce groupe AD = rôle admin
    ],

    // --- Divers ----------------------------------------------------------
    // true en développement (affiche le détail des erreurs), false en production
    'debug' => true,
];
