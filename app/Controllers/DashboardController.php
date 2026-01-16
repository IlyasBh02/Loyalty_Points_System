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

    public function index() {
        // after on recipir les points depuis le modele 
        $userPoints = 1250; 

        // affiche la vue
        echo $this->twig->render('dashboard.twig', [
            'points' => $userPoints,
            'user_name' => 'Ilyas'
        ]);
    }
}