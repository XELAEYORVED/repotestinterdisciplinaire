<?php
// =============================================================
//  COUCHE MODÈLE (en programmation objet)
//  Classe mère de tous les modèles : connexion + exécution des requêtes
// =============================================================
declare(strict_types=1);

abstract class Model
{
    // static : UNE seule connexion, partagée par tous les modèles pendant la requête HTTP
    // ?PDO   : un objet PDO, ou null tant qu'on ne s'est pas encore connecté
    private static ?PDO $bdd = null;

    // protected : utilisable par les classes filles (EmployeModel…), pas depuis un contrôleur.
    // TOUTES les requêtes passent par prepare() : protection contre l'injection SQL.
    protected function executerRequete(string $sql, array $params = []): PDOStatement
    {
        $requete = self::getBdd()->prepare($sql);
        $requete->execute($params);
        return $requete;
    }

    // Id de la dernière ligne insérée (après un INSERT)
    protected function dernierId(): int
    {
        return (int) self::getBdd()->lastInsertId();
    }

    // private : seule la classe Model touche à PDO
    private static function getBdd(): PDO
    {
        if (self::$bdd === null) {                       // première fois seulement
            $config = require __DIR__ . '/../config/config.php';
            $db = $config['db'];
            self::$bdd = new PDO($db['dsn'], $db['user'], $db['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erreur SQL = exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // $ligne['nom']
                PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées
            ]);
        }
        return self::$bdd;
    }
}
