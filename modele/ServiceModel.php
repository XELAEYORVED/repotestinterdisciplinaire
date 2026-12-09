<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';

// Tout le SQL de la table service
class ServiceModel extends Model
{
    // Pour remplir la liste déroulante du formulaire employé
    public function tous(): array
    {
        return $this->executerRequete('SELECT id, nom FROM service ORDER BY nom')->fetchAll();
    }

    public function existe(int $id): bool
    {
        return $this->executerRequete('SELECT 1 FROM service WHERE id = ?', [$id])->fetch() !== false;
    }
}
