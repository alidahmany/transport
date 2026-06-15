<?php

require_once __DIR__ . '/../config/database.php';

class Reservation
{
    private $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function getAll()
    {
        $sql = "SELECT reservations.*, users.nom, users.prenom, trajets.lieu_depart, trajets.destination
                FROM reservations
                LEFT JOIN users ON reservations.user_id = users.id
                LEFT JOIN trajets ON reservations.trajet_id = trajets.id
                ORDER BY reservations.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $trajet_id, $nombre_passagers)
    {
        $sql = "INSERT INTO reservations
                (user_id, trajet_id, nombre_passagers)
                VALUES (?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $user_id,
            $trajet_id,
            $nombre_passagers
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM reservations WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$id]);
    }
}