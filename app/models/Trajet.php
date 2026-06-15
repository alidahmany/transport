<?php

require_once __DIR__ . '/../config/database.php';

class Trajet
{
    private $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function getAll()
    {
        $sql = "SELECT trajets.*, chauffeurs.id AS chauffeur_id, vehicules.immatriculation
                FROM trajets
                LEFT JOIN chauffeurs ON trajets.chauffeur_id = chauffeurs.id
                LEFT JOIN vehicules ON trajets.vehicule_id = vehicules.id
                ORDER BY trajets.date_depart DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($date_depart, $heure_depart, $lieu_depart, $destination, $type_transport, $statut)
    {
        $sql = "INSERT INTO trajets
                (date_depart, heure_depart, lieu_depart, destination, type_transport, statut)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $date_depart,
            $heure_depart,
            $lieu_depart,
            $destination,
            $type_transport,
            $statut
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM trajets WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$id]);
    }
}