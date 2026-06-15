<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = $_GET['page'] ?? 'home';

$publicPages = ['home', 'login', 'register', 'logout', '404'];

$protectedPages = [
    'dashboard_admin' => ['admin'],
    'dashboard_chauffeur' => ['chauffeur'],
    'dashboard_client' => ['client'],
    'trajets' => ['admin', 'chauffeur'],
    'chauffeurs' => ['admin'],
    'vehicules' => ['admin'],
    'reservations' => ['client'],
    'mes_reservations' => ['client'],
    'annuler_reservation' => ['client'],
    'reserver_trajet' => ['client'],
];

$allPages = array_merge($publicPages, array_keys($protectedPages));

if (!in_array($page, $allPages, true)) {
    require_once '../app/views/errors/404.php';
    exit;
}

if (isset($protectedPages[$page])) {

    if (empty($_SESSION['user']) || empty($_SESSION['user']['role'])) {
        header('Location: index.php?page=login');
        exit;
    }

    if (!in_array($_SESSION['user']['role'], $protectedPages[$page], true)) {
        require_once '../app/views/errors/404.php';
        exit;
    }
}

switch ($page) {
    case 'home':
        require_once '../app/views/home.php';
        break;

    case 'login':
        require_once '../app/controllers/AuthController.php';
        (new AuthController())->login();
        break;

    case 'register':
        require_once '../app/controllers/AuthController.php';
        (new AuthController())->register();
        break;

    case 'logout':
        require_once '../app/controllers/AuthController.php';
        (new AuthController())->logout();
        break;

    case 'dashboard_admin':
        require_once '../app/views/dashboard_admin.php';
        break;

    case 'dashboard_chauffeur':
        require_once '../app/views/dashboard_chauffeur.php';
        break;

    case 'dashboard_client':
        require_once '../app/views/dashboard_client.php';
        break;

    case 'reservations':
        require_once '../app/controllers/ReservationController.php';
        (new ReservationController())->index();
        break;

    case 'reserver_trajet':
        require_once '../app/controllers/ReservationController.php';
        (new ReservationController())->store();
        break;

    case 'mes_reservations':
        require_once '../app/controllers/ReservationController.php';
        (new ReservationController())->mesReservations();
        break;

    case 'annuler_reservation':
        require_once '../app/controllers/ReservationController.php';
        (new ReservationController())->cancel();
        break;

    default:
        require_once '../app/views/errors/404.php';
        break;
}