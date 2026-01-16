<?php
namespace App\Controllers;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class DashboardController {
    private $twig;

    public function __construct() {
        // configure Twig
        $loader = new FilesystemLoader(__DIR__ . '/../../views');
        $this->twig = new Environment($loader);
    }

    // public function index() {
    //     // after on recipir les points depuis le modele 
    //     $userPoints = 1250; 

    //     // affiche la vue
    //     echo $this->twig->render('dashboard.twig', [
    //         'points' => $userPoints,
    //         'user_name' => 'Ilyas'
    //     ]);
    // }

    public function index() {
    $userModel = new \App\Models\User();
    // On récupère les infos fraîches de l'utilisateur connecté
    $user = $userModel->findById($_SESSION['user_id']);

    echo $this->twig->render('dashboard.twig', [
        'user' => $user
    ]);
}
}