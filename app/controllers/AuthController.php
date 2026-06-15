<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    public function register()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $userModel = new User();

            $nom = trim($_POST['nom']);
            $prenom = trim($_POST['prenom']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $role = $_POST['role'];

            try {

                $userModel->create(
                    $nom,
                    $prenom,
                    $email,
                    $password,
                    $role
                );

                header('Location: index.php?page=login');
                exit;

            } catch (PDOException $e) {

                $error = "Cet email est déjà utilisé.";

                require_once __DIR__ . '/../views/register.php';
                return;
            }
        }

        require_once __DIR__ . '/../views/register.php';
    }

    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $userModel = new User();

            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $user = $userModel->login($email, $password);

            if ($user) {

                $_SESSION['user'] = $user;

                switch ($user['role']) {

                    case 'admin':
                        header('Location: index.php?page=dashboard_admin');
                        break;

                    case 'chauffeur':
                        header('Location: index.php?page=dashboard_chauffeur');
                        break;

                    case 'client':
                        header('Location: index.php?page=dashboard_client');
                        break;
                }

                exit;
            }

            $error = "Email ou mot de passe incorrect.";
        }

        require_once __DIR__ . '/../views/login.php';
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();

        header('Location: index.php?page=home');
        exit;
    }
}