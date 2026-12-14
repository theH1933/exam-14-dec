<?php
namespace App\Models;

use PDO;

/** Accès à la table LIVREUR : tout le SQL est ici. */
class LivreurModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM LIVREUR ORDER BY NOM')->fetchAll();
    }
}
