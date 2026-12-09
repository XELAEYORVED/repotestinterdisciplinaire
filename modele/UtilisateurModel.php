<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';

// Comptes locaux (quand l'authentification n'est pas branchée sur l'Active Directory)
class UtilisateurModel extends Model
{
    public function trouverParLogin(string $login): ?array
    {
        $ligne = $this->executerRequete(
            'SELECT login, nom_complet, mot_de_passe, role FROM utilisateur WHERE login = ?',
            [$login]
        )->fetch();

        return $ligne === false ? null : $ligne;
    }
}
