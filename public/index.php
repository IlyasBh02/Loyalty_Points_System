<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';

$url = $_SERVER['REQUEST_URI'] ?? '/';

// separe URL pour obtenir route
$route = parse_url($url, PHP_URL_PATH);

// Logique de routage de base
if ($route === '/' || $route === '/dashboard') {
    $controller = new \App\Controllers\DashboardController();
    $controller->index();
} elseif ($route === '/login') {
    $controller = new \App\Controllers\AuthController();
    $controller->login();
} else {
    echo "404 - Page non trouvée";
}