<?php
// =============================================================
//  Vérification des identifiants : base locale OU Active Directory
//  Renvoie ['login', 'nom', 'role'] si c'est bon, null sinon
// =============================================================
declare(strict_types=1);

require_once __DIR__ . '/outils.php';
require_once __DIR__ . '/../modele/UtilisateurModel.php';

function authentifier(string $login, string $motDePasse): ?array
{
    return config('auth')['mode'] === 'ldap'
        ? authentifierLdap($login, $motDePasse)
        : authentifierLocal($login, $motDePasse);
}

// --- Comptes de la table utilisateur (pour développer sans Active Directory) ---
function authentifierLocal(string $login, string $motDePasse): ?array
{
    $compte = (new UtilisateurModel())->trouverParLogin($login);

    // password_verify compare le mot de passe tapé avec le HASH stocké (jamais le mot de passe en clair)
    if ($compte === null || !password_verify($motDePasse, $compte['mot_de_passe'])) {
        return null;
    }
    return ['login' => $compte['login'], 'nom' => $compte['nom_complet'], 'role' => $compte['role']];
}

// --- Comptes de l'Active Directory, via LDAP ---
function authentifierLdap(string $login, string $motDePasse): ?array
{
    if (!function_exists('ldap_connect')) {
        throw new Exception("L'extension PHP ldap n'est pas activée (php.ini : extension=ldap).");
    }

    // IMPORTANT : un bind avec un mot de passe vide est un « bind anonyme », souvent ACCEPTÉ.
    // Sans ce test, n'importe qui se connecterait.
    if ($login === '' || $motDePasse === '') {
        return null;
    }

    $cfg  = config('auth');
    $ldap = ldap_connect($cfg['ldap_uri']);               // prépare la connexion
    ldap_set_option($ldap, LDAP_OPT_PROTOCOL_VERSION, 3); // obligatoire avec l'AD
    ldap_set_option($ldap, LDAP_OPT_REFERRALS, 0);
    ldap_set_option($ldap, LDAP_OPT_NETWORK_TIMEOUT, 5);

    // UPN : login@domaine ; le @ masque l'avertissement PHP en cas de refus
    if (!@ldap_bind($ldap, $login . '@' . $cfg['domaine'], $motDePasse)) {
        ldap_unbind($ldap);
        return null;
    }

    // Nom affiché + groupes (memberOf) pour le rôle ; ldap_escape contre l'injection LDAP
    $filtre    = '(sAMAccountName=' . ldap_escape($login, '', LDAP_ESCAPE_FILTER) . ')';
    $recherche = ldap_search($ldap, $cfg['base_dn'], $filtre, ['displayname', 'memberof']);
    $entrees   = $recherche ? ldap_get_entries($ldap, $recherche) : ['count' => 0];
    ldap_unbind($ldap);

    $role = 'lecteur';
    foreach ($entrees[0]['memberof'] ?? [] as $cle => $dn) {
        if ($cle !== 'count' && stripos((string) $dn, 'CN=' . $cfg['groupe_admin'] . ',') === 0) {
            $role = 'admin';
        }
    }
    return ['login' => $login, 'nom' => $entrees[0]['displayname'][0] ?? $login, 'role' => $role];
}
