<?php
namespace App\Controllers;

use App\Models\User;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class AuthController {
    private $twig;
    private $userModel;

    public function __construct() {
        $loader = new FilesystemLoader(__DIR__ . '/../../views');
        $this->twig = new Environment($loader);
        $this->userModel = new User();
    }

    // Afficher et gérer l'inscription
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->userModel->register($name, $email, $password)) {
                header('Location: /login');
                exit;
            }
        }
        echo $this->twig->render('auth/register.twig');
    }

    // Afficher et gérer la connexion
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: /dashboard');
                exit;
            } else {
                $error = "Identifiants incorrects";
            }
        }
        echo $this->twig->render('auth/login.twig', ['error' => $error ?? null]);
    }

    public function logout() {
        session_destroy();
        header('Location: /login');
    }
}