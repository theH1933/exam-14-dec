<?php
namespace App\Controllers;

use App\Models\AccueilModel;
use Flight;
use PDOException;

class AccueilController
{
    public function index(): void
    {
        try {
            $dbStatus = 'Connecté à MySQL (version ' . (new AccueilModel(Flight::db()))->version() . ')';
        } catch (PDOException $e) {
            $dbStatus = 'Erreur de connexion : ' . $e->getMessage();
        }
        Flight::render('accueil', ['dbStatus' => $dbStatus]);
    }
}
