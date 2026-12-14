<?php
namespace App\Models;

use PDO;

/** Accès à la table TOURNEE : tout le SQL est ici. */
class TourneeModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query(
            'SELECT t.*, m.IMMATRICULATION, l.NOM, l.PRENOM, d.LIEU, z.NOM AS ZONE
             FROM TOURNEE t
             JOIN MOTO m    ON m.ID = t.ID_MOTO
             JOIN LIVREUR l ON l.ID = t.ID_LIVREUR
             JOIN DEPOT d   ON d.ID = t.ID_DEPOT
             JOIN ZONE z    ON z.ID = t.ID_ZONE
             ORDER BY t.DATE_HEURE_DEBUT DESC'
        )->fetchAll();
    }

    public function insert($row): void
    {
        $st = $this->db->prepare(
            'INSERT INTO TOURNEE(DATE_HEURE_DEBUT, DATE_HEURE_FIN, RECETTE, CARBURANT, ID_MOTO, ID_LIVREUR, ID_DEPOT, ID_ZONE)
             VALUES (?,?,?,?,?,?,?,?)'
        );
        $st->execute($row);
    }

    /** Le livreur a-t-il déjà roulé ce jour-là sur une AUTRE moto ? */
    public function autreMotoLeMemeJour(int $idLivreur, string $debut, int $idMoto): bool
    {
        $st = $this->db->prepare(
            'SELECT COUNT(*) FROM TOURNEE
             WHERE ID_LIVREUR = ? AND DATE(DATE_HEURE_DEBUT) = DATE(?) AND ID_MOTO <> ?'
        );
        $st->execute([$idLivreur, $debut, $idMoto]);
        return $st->fetchColumn() > 0;
    }

    /** Le livreur ou la moto est-il déjà en tournée sur ce créneau ? */
    public function chevauchement(int $idLivreur, int $idMoto, string $debut, string $fin): bool
    {
        $st = $this->db->prepare(
            'SELECT COUNT(*) FROM TOURNEE
             WHERE (ID_LIVREUR = ? OR ID_MOTO = ?)
               AND DATE_HEURE_DEBUT < ? AND DATE_HEURE_FIN > ?'
        );
        $st->execute([$idLivreur, $idMoto, $fin, $debut]);
        return $st->fetchColumn() > 0;
    }

    /** La distance du couple (dépôt, zone) est-elle connue ? */
    public function distanceConnue(int $idDepot, int $idZone): bool
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM DISTANCE WHERE ID_DEPOT = ? AND ID_ZONE = ?');
        $st->execute([$idDepot, $idZone]);
        return $st->fetchColumn() > 0;
    }
}
