<?php
namespace App\Models;

use PDO;

/** Modèle minimal : sert à tester la connexion à la base. */
class AccueilModel
{
    public function __construct(private PDO $db) {}

    public function version(): string
    {
        return (string) $this->db->query('SELECT VERSION()')->fetchColumn();
    }
}
