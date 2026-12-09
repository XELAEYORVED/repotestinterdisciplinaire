<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';

// Tout le SQL de la table employe : le CRUD complet
class EmployeModel extends Model
{
    // READ (liste) : un JOIN pour afficher le NOM du service et pas juste son numéro
    public function tous(): array
    {
        return $this->executerRequete(
            'SELECT e.id, e.nom, e.prenom, e.email, e.poste, e.date_embauche, s.nom AS service
             FROM employe e
             JOIN service s ON s.id = e.service_id
             ORDER BY e.nom, e.prenom'
        )->fetchAll();
    }

    // READ (un seul) : lève une exception 404 s'il n'existe pas
    public function trouver(int $id): array
    {
        $employe = $this->executerRequete(
            'SELECT id, nom, prenom, email, poste, date_embauche, service_id FROM employe WHERE id = ?',
            [$id]
        )->fetch();

        if ($employe === false) {          // fetch() renvoie false quand il n'y a aucune ligne
            throw new Exception("Aucun employé n° $id.", 404);
        }
        return $employe;
    }

    // CREATE : renvoie l'id du nouvel employé
    public function creer(array $d): int
    {
        $this->executerRequete(
            'INSERT INTO employe (nom, prenom, email, poste, date_embauche, service_id)
             VALUES (:nom, :prenom, :email, :poste, :date_embauche, :service_id)',
            $d
        );
        return $this->dernierId();
    }

    // UPDATE
    public function modifier(int $id, array $d): void
    {
        $this->executerRequete(
            'UPDATE employe
             SET nom = :nom, prenom = :prenom, email = :email, poste = :poste,
                 date_embauche = :date_embauche, service_id = :service_id
             WHERE id = :id',
            $d + ['id' => $id]
        );
    }

    // DELETE
    public function supprimer(int $id): void
    {
        $this->executerRequete('DELETE FROM employe WHERE id = ?', [$id]);
    }

    // Pour refuser deux employés avec le même e-mail (colonne UNIQUE)
    public function emailPris(string $email, ?int $saufId = null): bool
    {
        return $this->executerRequete(
            'SELECT 1 FROM employe WHERE email = ? AND id <> ?',
            [$email, $saufId ?? 0]
        )->fetch() !== false;
    }

    public function compter(): int
    {
        return (int) $this->executerRequete('SELECT COUNT(*) FROM employe')->fetchColumn();
    }
}
