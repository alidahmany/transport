<?php

require_once __DIR__ . '/../models/Reservation.php';

class ReservationController
{
    public function index()
    {
        $reservationModel = new Reservation();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reservationModel->create(
                $_POST['user_id'],
                $_POST['trajet_id'],
                $_POST['nombre_passagers']
            );

            header('Location: index.php?page=reservations');
            exit;
        }

        if (isset($_GET['delete'])) {
            $reservationModel->delete($_GET['delete']);

            header('Location: index.php?page=reservations');
            exit;
        }

        $reservations = $reservationModel->getAll();

        require_once __DIR__ . '/../views/reservations.php';
    }
}