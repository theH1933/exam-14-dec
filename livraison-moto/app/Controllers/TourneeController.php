<?php
namespace App\Controllers;

use App\Models\DepotModel;
use App\Models\LivreurModel;
use App\Models\MotoModel;
use App\Models\TourneeModel;
use App\Models\ZoneModel;
use Flight;

class TourneeController
{
    public function index(): void
    {
        $model = new TourneeModel(Flight::db());
        Flight::render('tournee_liste', ['tournees' => $model->findAll()]);
    }

    public function showAdd(): void
    {
        $this->renderForm();
    }

    public function add(): void
    {
        $data = Flight::request()->data;
        // datetime-local envoie "2026-12-10T08:00" : on le met au format MySQL
        $debut = str_replace('T', ' ', (string) $data->debut);
        $fin = str_replace('T', ' ', (string) $data->fin);
        $recette = (float) $data->recette;
        $carburant = (float) $data->carburant;
        $idMoto = (int) $data->id_moto;
        $idLivreur = (int) $data->id_livreur;
        $idDepot = (int) $data->id_depot;
        $idZone = (int) $data->id_zone;

        $tournee = new TourneeModel(Flight::db());

        // Contrôles
        $error = null;
        if (strtotime($fin) <= strtotime($debut)) {
            $error = 'La date de fin doit être postérieure à la date de début.';
        } elseif ($recette < 0 || $carburant < 0) {
            $error = 'La recette et le carburant doivent être positifs.';
        } elseif (!$tournee->distanceConnue($idDepot, $idZone)) {
            $error = 'Distance inconnue pour ce dépôt et cette zone.';
        } elseif ($tournee->autreMotoLeMemeJour($idLivreur, $debut, $idMoto)) {
            $error = 'Ce livreur a déjà utilisé une autre moto ce jour-là.';
        } elseif ($tournee->chevauchement($idLivreur, $idMoto, $debut, $fin)) {
            $error = 'Ce livreur ou cette moto est déjà en tournée sur ce créneau.';
        }

        if ($error !== null) {
            $this->renderForm($error, $data->getData());
            return;
        }

        $row = [$debut, $fin, $recette, $carburant, $idMoto, $idLivreur, $idDepot, $idZone];
        $tournee->insert($row);
        Flight::redirect('/tournees');
    }

    /** Affiche le formulaire avec les listes déroulantes (et l'erreur éventuelle). */
    private function renderForm(?string $error = null, array $old = []): void
    {
        $db = Flight::db();
        Flight::render('tournee_form', [
            'motos'    => (new MotoModel($db))->findAll(),
            'livreurs' => (new LivreurModel($db))->findAll(),
            'depots'   => (new DepotModel($db))->findAll(),
            'zones'    => (new ZoneModel($db))->findAll(),
            'error'    => $error,
            'old'      => $old,
        ]);
    }
}
