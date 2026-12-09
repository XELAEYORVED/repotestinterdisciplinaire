# Intranet & extranet en PHP MVC — Modèle en objet, le reste en procédural

Projet d'étude, proche du projet interdisciplinaire (une brasserie) :

- un **intranet** avec login (compte local **ou Active Directory**) et deux rôles : **admin** (tout modifier) et **lecteur** (consulter) ;
- la gestion des **employés** et des **produits** (CRUD complet) ;
- un **extranet** public qui n'affiche que les produits publiés.

**Le choix d'architecture :**

| Couche | Style | Où |
|---|---|---|
| **Modèle** | **programmation objet** : une classe abstraite `Model` + une classe par table | `modele/` |
| **Contrôleur** | **procédural** : une fonction par action | `controleur/` |
| **Vue** | **procédural** : `ob_start()` / `ob_get_clean()` + un gabarit commun (comme l'étape 2-3 du TD) | `vue/` |
| **Contrôleur frontal** | un `switch` sur `$_GET['action']` dans un `try/catch` (comme l'étape 3 du TD) | `public/intranet/index.php`, `public/extranet/index.php` |

Pas de Composer ni de namespaces : les fichiers sont chargés avec `require_once`.

---

## 1. Installer et lancer (Mac + MAMP)

1. Dans phpMyAdmin, onglet *Importer* : `sql/schema.sql`, puis `sql/donnees.sql`.
2. Copie `config/config.example.php` en `config/config.php` (avec MAMP : port 8889, `root` / `root`, déjà réglé).
3. Intranet :
   ```bash
   php -S localhost:8000 -t public/intranet
   ```
   → http://localhost:8000
4. Extranet (deuxième terminal) :
   ```bash
   php -S localhost:8001 -t public/extranet
   ```
   → http://localhost:8001

| Identifiant | Mot de passe | Rôle |
|---|---|---|
| `admin` | `admin123` | admin |
| `lecteur` | `lecteur123` | lecteur |

---

## 2. L'arborescence

```
projet-mvc-simple/
├── config/
│   ├── config.example.php     modèle de configuration
│   └── config.php             TA configuration (mots de passe, jamais sur Git)
├── modele/                    LE MODÈLE, EN OBJET : tout le SQL est ici
│   ├── Model.php              classe abstraite : connexion PDO unique + executerRequete()
│   ├── EmployeModel.php       extends Model : CRUD de la table employe
│   ├── ProduitModel.php       extends Model : CRUD de la table produit
│   ├── ServiceModel.php       extends Model : table service
│   └── UtilisateurModel.php   extends Model : comptes locaux
├── controleur/                LES CONTRÔLEURS, EN FONCTIONS
│   ├── outils.php             session, rôles, CSRF, rediriger(), getEntier(), afficherVue(), e()…
│   ├── authentification.php   authentifier() : base locale OU Active Directory (LDAP)
│   ├── intranet.php           accueil(), login(), listeEmployes(), creerEmploye()…
│   └── extranet.php           catalogue(), ficheProduit()
├── vue/                       LES VUES : HTML + affichage uniquement
│   ├── gabarit.php            HTML commun (en-tête, menu, pied de page)
│   ├── accueil.php  login.php  erreur.php
│   ├── employes/  produits/  catalogue/
├── public/                    SEUL dossier accessible depuis le web
│   ├── intranet/index.php     contrôleur frontal de l'intranet (+ style.css)
│   └── extranet/index.php     contrôleur frontal de l'extranet (+ style.css)
└── sql/                       schema.sql, donnees.sql, utilisateur_app.sql
```

Sur le serveur (IIS), l'intranet et l'extranet sont **deux sites** dont les racines sont `public/intranet` et `public/extranet`. Le reste (`config/`, `modele/`, `controleur/`, `vue/`) est inaccessible depuis le navigateur, mais partagé par les deux sites.

---

## 3. La couche Modèle en objet

### La classe mère `modele/Model.php`

```php
abstract class Model
{
    private static ?PDO $bdd = null;      // UNE connexion, partagée par tous les modèles

    protected function executerRequete(string $sql, array $params = []): PDOStatement
    {
        $requete = self::getBdd()->prepare($sql);   // toujours une requête préparée
        $requete->execute($params);
        return $requete;
    }

    private static function getBdd(): PDO { /* crée la connexion la première fois seulement */ }
}
```

| Mot-clé | Sens | Pourquoi |
|---|---|---|
| `abstract` | on ne fait jamais `new Model()`, on en hérite | Model ne représente aucune table, c'est un socle commun |
| `private static ?PDO $bdd` | propriété de la **classe**, partagée ; `?PDO` = PDO ou null | une seule connexion par requête HTTP |
| `self::` | accès à un membre `static` | (`$this->` pour un membre d'objet) |
| `protected` | accessible dans `Model` et ses **classes filles** | seuls les modèles exécutent du SQL |
| `private` | accessible dans `Model` seulement | personne ne touche PDO directement |

### Une classe fille : `modele/EmployeModel.php`

```php
class EmployeModel extends Model                 // héritage : reçoit executerRequete()
{
    public function tous(): array               { /* SELECT … JOIN service … */ }
    public function trouver(int $id): array      { /* SELECT … WHERE id = ? ; 404 si absent */ }
    public function creer(array $d): int         { /* INSERT … */ }
    public function modifier(int $id, array $d): void { /* UPDATE … */ }
    public function supprimer(int $id): void     { /* DELETE … */ }
}
```

### Comment le contrôleur (procédural) utilise le modèle (objet)

```php
function listeEmployes(): void
{
    exigerConnexion();
    afficherVue('employes/liste', ['employes' => (new EmployeModel())->tous()]);
}
```

On **crée un objet** modèle avec `new`, puis on appelle sa méthode avec `->`. Le contrôleur ne voit jamais de SQL.

---

## 4. Le trajet d'une requête (à savoir raconter au jury)

Un admin clique sur « Modifier » pour l'employé n° 3 :

1. Le navigateur demande `index.php?action=employe_modifier&id=3`.
2. **Contrôleur frontal** (`public/intranet/index.php`) : démarre la session ; le `switch` lit `action`, valide `id` avec `getEntier()` et appelle `modifierEmploye(3)`. C'est le **routage**.
3. **Contrôleur** (`modifierEmploye()` dans `controleur/intranet.php`) : `exigerAdmin()` (403 sinon), puis `(new EmployeModel())->trouver(3)`.
4. **Modèle** : requête préparée `SELECT … WHERE id = ?`. Si l'employé n'existe pas → `throw new Exception('…', 404)`.
5. Le contrôleur appelle `afficherVue('employes/form', [...])` : il ajoute le contexte (utilisateur, rôle, message, jeton CSRF), fait `extract()` puis `require` de la vue.
6. **Vue** (`vue/employes/form.php`) : `ob_start()`, le HTML du formulaire, `$contenu = ob_get_clean()`, puis `require` du **gabarit**, qui affiche `$contenu` au bon endroit.
7. L'admin envoie le formulaire en **POST** avec le jeton CSRF caché.
8. Le contrôleur vérifie le POST et le CSRF, **valide** les champs, appelle `->modifier()`, puis **redirige** vers la liste avec un message (**Post/Redirect/Get**).

Toute exception remonte au `catch` du contrôleur frontal, qui appelle `afficherErreur()` : le message pour une erreur 4xx, un message générique pour une erreur technique.

---

## 5. Ordre de lecture conseillé

| # | Fichier | Ce que tu y apprends |
|---|---|---|
| 1 | `sql/schema.sql` | le MLD en SQL : clés, clé étrangère 1-N, DECIMAL, CHECK |
| 2 | `modele/Model.php` | la classe abstraite, `static`, `protected`, requêtes préparées |
| 3 | `modele/EmployeModel.php` | héritage, CRUD, JOIN, `fetch` / `fetchAll`, exception 404 |
| 4 | `public/intranet/index.php` | contrôleur frontal, routage, `try/catch` |
| 5 | `controleur/outils.php` | session, rôles, CSRF, PRG, `afficherVue()`, `e()` |
| 6 | `controleur/intranet.php` | les actions : un CRUD complet + validation côté serveur |
| 7 | `vue/employes/liste.php` + `vue/gabarit.php` | `ob_start()` / `ob_get_clean()`, suppression par formulaire POST |
| 8 | `controleur/authentification.php` | login local (`password_verify`) et LDAP (`ldap_bind`) |
| 9 | `public/extranet/index.php` + `controleur/extranet.php` | site public qui réutilise les mêmes modèles |

---

## 6. Sécurité

| Menace | Protection | Où |
|---|---|---|
| Injection SQL | requêtes préparées, toujours | `Model::executerRequete()` |
| XSS | `e()` = `htmlspecialchars` sur toute donnée affichée | vues |
| CSRF | jeton secret dans chaque formulaire POST | `jetonCsrf()`, `exigerPostValide()` |
| Accès non autorisé | `exigerConnexion()` / `exigerAdmin()` | début de chaque action |
| Suppression par lien | suppression uniquement en POST (405 sinon) | contrôleur frontal |
| Mots de passe | `password_hash` / `password_verify` ; aucun stockage en mode LDAP | `authentification.php` |
| Bind LDAP anonyme | mot de passe vide refusé avant le bind | `authentifierLdap()` |
| Injection LDAP | `ldap_escape()` | `authentifierLdap()` |
| Fixation de session | `session_regenerate_id(true)` au login | `login()` |
| Fuite d'infos techniques | message générique si `debug` = false | `afficherErreur()` |
| Données invalides | validation serveur + contraintes SQL | `validerEmploye()`, `schema.sql` |
| Droits SQL trop larges | utilisateur MySQL dédié | `sql/utilisateur_app.sql` |

---

## 7. Brancher l'Active Directory

Dans `config/config.php` : `'mode' => 'ldap'`, puis renseigne `ldap_uri` (IP du contrôleur de domaine), `domaine`, `base_dn` et `groupe_admin` (membres de ce groupe = admin). Il faut l'extension PHP **ldap** et le port 389 ouvert vers le contrôleur de domaine.

À tester : bon mot de passe, mauvais mot de passe, **mot de passe vide**, identifiant `*`, compte admin, compte lecteur. (Le mode LDAP n'a pas pu être testé ici sans Active Directory.)

---

## 8. Déployer sur IIS

1. Rôle IIS + CGI ; PHP 8 **NTS** ; dans `php.ini` : `extension=ldap`, `extension=pdo_mysql`, `extension=mbstring`.
2. Mappage `*.php` → `FastCgiModule` → `php-cgi.exe` ; document par défaut `index.php`.
3. Deux sites IIS : chemins physiques `…\public\intranet` et `…\public\extranet`, liaisons sur `intranet.domaine.lan` et `extranet.domaine.lan` (+ enregistrements DNS).
4. `config.php` : `debug` à `false`, utilisateur MySQL dédié, mode `ldap`.

---

## 9. Exercices pour te l'approprier

1. Retrouve la ligne qui empêche un lecteur de supprimer un employé.
2. Ajoute la colonne « Description » dans la liste des produits de l'intranet.
3. **Modèle** : ajoute dans `EmployeModel` une méthode `parService(int $serviceId): array`, puis un filtre par service sur la liste des employés.
4. **Nouveau CRUD** : la gestion des **services**. Complète `ServiceModel` (`trouver`, `creer`, `modifier`, `supprimer`), ajoute les fonctions de contrôleur, les vues et les `case` du routage. Que se passe-t-il quand on supprime un service qui a encore des employés ?
5. **Relation N-N** : un employé fabrique plusieurs produits, un produit est fabriqué par plusieurs employés. MCD, table d'association `fabriquer(employe_id, produit_id)`, un nouveau modèle, et l'affichage sur la fiche produit.
6. **Extranet** : une recherche par nom (`WHERE nom LIKE ?` avec `'%' . $recherche . '%'`).
