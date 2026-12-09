<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';

// Tout le SQL de la table produit
class ProduitModel extends Model
{
    // Intranet : tous les produits
    public function tous(): array
    {
        return $this->executerRequete('SELECT id, nom, prix, stock, publie FROM produit ORDER BY nom')->fetchAll();
    }

    // Extranet : seulement les produits publiés
    public function publies(): array
    {
        return $this->executerRequete(
            'SELECT id, nom, description, prix, stock FROM produit WHERE publie = TRUE ORDER BY nom'
        )->fetchAll();
    }

    // $seulementPublie = true pour l'extranet : un produit non publié reste invisible
    public function trouver(int $id, bool $seulementPublie = false): array
    {
        $sql = 'SELECT id, nom, description, prix, stock, publie FROM produit WHERE id = ?';
        if ($seulementPublie) {
            $sql .= ' AND publie = TRUE';
        }
        $produit = $this->executerRequete($sql, [$id])->fetch();

        if ($produit === false) {
            throw new Exception("Aucun produit n° $id.", 404);
        }
        return $produit;
    }

    public function creer(array $d): int
    {
        $this->executerRequete(
            'INSERT INTO produit (nom, description, prix, stock, publie)
             VALUES (:nom, :description, :prix, :stock, :publie)',
            $d
        );
        return $this->dernierId();
    }

    public function modifier(int $id, array $d): void
    {
        $this->executerRequete(
            'UPDATE produit
             SET nom = :nom, description = :description, prix = :prix, stock = :stock, publie = :publie
             WHERE id = :id',
            $d + ['id' => $id]
        );
    }

    public function supprimer(int $id): void
    {
        $this->executerRequete('DELETE FROM produit WHERE id = ?', [$id]);
    }

    public function compter(): int
    {
        return (int) $this->executerRequete('SELECT COUNT(*) FROM produit')->fetchColumn();
    }

    public function compterEnRupture(): int
    {
        return (int) $this->executerRequete('SELECT COUNT(*) FROM produit WHERE stock = 0')->fetchColumn();
    }
}
