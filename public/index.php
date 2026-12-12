<?php

declare(strict_types=1);

// 1. Global setup (runs once per request)
error_reporting(E_ALL);
ini_set('display_errors', '1'); // Turn off before final production/submission

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

use App\Controllers\HomeController;
use App\Controllers\AuthController;

// 2. Read the requested route (default to 'home' if ?page is missing)
$page = $_GET['page'] ?? 'home';

// 3. Whitelist routing: map allowed route names to [ControllerClass, 'methodName']
$routes = [
    'home'     => [HomeController::class, 'index'],
    'login'    => [AuthController::class, 'loginForm'],
    'register' => [AuthController::class, 'registerForm'],
    'logout'   => [AuthController::class, 'logout'],
];

// 4. Dispatch or return 404
if (!isset($routes[$page])) {
    http_response_code(404);
    echo '404 - Stránka nenalezena'; // Later replace with View::render('errors/404')
    exit;
}

[$controllerClass, $method] = $routes[$page];
$controller = new $controllerClass();
$controller->$method();