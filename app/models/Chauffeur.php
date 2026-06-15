<?php

require_once __DIR__ . '/../config/database.php';

class Chauffeur
{
    private $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function getAll()
    {
        $sql = "SELECT chauffeurs.*, users.nom, users.prenom, users.email
                FROM chauffeurs
                LEFT JOIN users ON chauffeurs.user_id = users.id
                ORDER BY chauffeurs.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $telephone, $permis, $disponibilite, $horaires_travail)
    {
        $sql = "INSERT INTO chauffeurs
                (user_id, telephone, permis, disponibilite, horaires_travail)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $user_id,
            $telephone,
            $permis,
            $disponibilite,
            $horaires_travail
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM chauffeurs WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$id]);
    }
}