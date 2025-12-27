<?php

require_once '../app/Config/Database.php';
require_once '../app/Models/User.php';

class AuthController {
    public function showLogin() {
        require_once '../views/layouts/header.php';
        require_once '../views/login.php';
        require_once '../views/layouts/footer.php';
    }

    public function showRegister() {
        require_once '../views/layouts/header.php';
        require_once '../views/register.php';
        require_once '../views/layouts/footer.php';
    }

    public function handleRegister() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // CSRF Verification
            verifyCsrfToken($_POST['csrf_token'] ?? '');

            $database = new Database();
            $db = $database->connect();
            $user = new User($db);

            $user->first_name = $_POST['first_name'];
            $user->last_name = $_POST['last_name'];
            $user->email = $_POST['email'];
            $user->password = $_POST['password']; 

            if ($user->createFullUser()) {
                header("Location: /login?status=registered");
                exit();
            } else {
                echo "Registration failed. Email might already exist.";
            }
        }
    }

    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // CSRF Verification
            verifyCsrfToken($_POST['csrf_token'] ?? '');

            $database = new Database();
            $db = $database->connect();
            $user = new User($db);

            $user->email = $_POST['email'];
            $user->password = $_POST['password'];

            if ($user->login()) {
                $_SESSION['user_id'] = $user->id;
                $_SESSION['user_name'] = $user->first_name;
                $_SESSION['user_role'] = $user->role;
                
                // Role-Based Redirection
                if ($_SESSION['user_role'] === 'coach') {
                    header("Location: /coach/dashboard");
                } else {
                    header("Location: /dashboard");
                }
                exit();
            } else {
                header("Location: /login?error=invalid");
                exit();
            }
        }
    }

    public function logout() {
        session_destroy();
        header("Location: /");
        exit();
    }
}
