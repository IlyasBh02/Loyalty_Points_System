<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;

// 1️⃣ Récupérer l’URL
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 2️⃣ Supprimer le base path du projet
$basePath = '/Loyalty_Points_System/public';
$route = str_replace($basePath, '', $uri);

// 3️⃣ Router
switch ($route) {

    case '':
    case '/':
        echo "Hello Mr.Ilyas";
        break;

    case '/login':
        (new AuthController())->login();
        break;

    case '/register':
        (new AuthController())->register();
        break;

    case '/logout':
        (new AuthController())->logout();
        break;

    case '/dashboard':
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Loyalty_Points_System/public/login');
            exit;
        }
        (new DashboardController())->index();
        break;

    default:
        http_response_code(404);
        echo "404 - Page non trouvée";
}
