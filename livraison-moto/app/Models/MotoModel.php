<?php
namespace App\Models;

use PDO;

/** Accès à la table MOTO : tout le SQL est ici. */
class MotoModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM MOTO ORDER BY IMMATRICULATION')->fetchAll();
    }
}
