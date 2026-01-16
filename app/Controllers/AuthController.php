<?php
namespace App\Controllers;

use App\Models\User;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class AuthController {
    private $twig;
    private $userModel;

    public function __construct() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start(); // ✅ Démarre la session seulement si aucune n'est active
    }

    $loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../../views');
    $this->twig = new \Twig\Environment($loader);

    $this->userModel = new User();
}


    // Afficher et gérer l'inscription
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            // On utilise create() car register() est commentée
            if ($this->userModel->create($email, $password, $name)) {
                header('Location: /login');
                exit;
            } else {
                $error = "Erreur lors de l'inscription";
            }
        }

        echo $this->twig->render('auth/register.twig', [
            'error' => $error ?? null
        ]);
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

        echo $this->twig->render('auth/login.twig', [
            'error' => $error ?? null
        ]);
    }

    public function logout() {
        session_start();           // ✅ Assurer que la session est démarrée
        $_SESSION = [];            // ✅ Nettoyer toutes les variables de session
        session_destroy();         // ✅ Détruire la session
        header('Location: /login');
        exit;
    }
}
