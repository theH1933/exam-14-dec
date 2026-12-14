<?php
namespace App\Models;

use PDO;

/** Accès à la table ZONE : tout le SQL est ici. */
class ZoneModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM ZONE ORDER BY NOM')->fetchAll();
    }
}
