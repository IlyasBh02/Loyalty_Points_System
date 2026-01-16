<?php
namespace App\Controllers;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class DashboardController {
    private $twig;

    public function __construct() {
        // On configure Twig
        $loader = new FilesystemLoader(__DIR__ . '/../../views');
        $this->twig = new Environment($loader);
    }

    public function index() {
        // Plus tard, on récupérera les points depuis le modèle ici
        $userPoints = 1250; 

        // On affiche la vue
        echo $this->twig->render('dashboard.twig', [
            'points' => $userPoints,
            'user_name' => 'Ilyas'
        ]);
    }
}