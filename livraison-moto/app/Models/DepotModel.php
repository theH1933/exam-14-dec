<?php
namespace App\Models;

use PDO;

/** Accès à la table DEPOT : tout le SQL est ici. */
class DepotModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM DEPOT ORDER BY LIEU')->fetchAll();
    }
}
