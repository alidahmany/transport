<?php

require_once __DIR__ . '/../config/database.php';

class Vehicule
{
    private $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM vehicules ORDER BY id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($immatriculation, $type, $capacite, $etat)
    {
        $sql = "INSERT INTO vehicules
                (immatriculation, type, capacite, etat)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $immatriculation,
            $type,
            $capacite,
            $etat
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM vehicules WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$id]);
    }
}