<?php

require_once __DIR__ . '/../models/Trajet.php';

class TrajetController
{
    public function index()
    {
        $trajetModel = new Trajet();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $trajetModel->create(
                $_POST['date_depart'],
                $_POST['heure_depart'],
                $_POST['lieu_depart'],
                $_POST['destination'],
                $_POST['type_transport'],
                $_POST['statut']
            );

            header('Location: index.php?page=trajets');
            exit;
        }

        if (isset($_GET['delete'])) {
            $trajetModel->delete($_GET['delete']);

            header('Location: index.php?page=trajets');
            exit;
        }

        $trajets = $trajetModel->getAll();

        require_once __DIR__ . '/../views/trajets.php';
    }
}