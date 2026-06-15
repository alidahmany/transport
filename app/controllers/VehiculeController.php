<?php

require_once __DIR__ . '/../models/Vehicule.php';

class VehiculeController
{
    public function index()
    {
        $vehiculeModel = new Vehicule();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $vehiculeModel->create(
                $_POST['immatriculation'],
                $_POST['type'],
                $_POST['capacite'],
                $_POST['etat']
            );

            header('Location: index.php?page=vehicules');
            exit;
        }

        if (isset($_GET['delete'])) {
            $vehiculeModel->delete($_GET['delete']);

            header('Location: index.php?page=vehicules');
            exit;
        }

        $vehicules = $vehiculeModel->getAll();

        require_once __DIR__ . '/../views/vehicules.php';
    }
}