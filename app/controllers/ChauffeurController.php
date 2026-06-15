<?php

require_once __DIR__ . '/../models/Chauffeur.php';

class ChauffeurController
{
    public function index()
    {
        $chauffeurModel = new Chauffeur();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $chauffeurModel->create(
                $_POST['user_id'],
                $_POST['telephone'],
                $_POST['permis'],
                $_POST['disponibilite'],
                $_POST['horaires_travail']
            );

            header('Location: index.php?page=chauffeurs');
            exit;
        }

        if (isset($_GET['delete'])) {
            $chauffeurModel->delete($_GET['delete']);

            header('Location: index.php?page=chauffeurs');
            exit;
        }

        $chauffeurs = $chauffeurModel->getAll();

        require_once __DIR__ . '/../views/chauffeurs.php';
    }
}