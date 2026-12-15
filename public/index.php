<?php

declare(strict_types=1);

// 1. Global setup (runs once per request)
error_reporting(E_ALL);
ini_set('display_errors', '1'); // Turn off before final production/submission

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

// Kontrola uživatele jestli není blokován
if (isset($_SESSION['user_id'])) {
    $userModel = new \App\Models\UserModel();
    $currentUser = $userModel->findById((int) $_SESSION['user_id']);

    if ($currentUser === null || (int) $currentUser['is_blocked'] === 1) {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?page=login&blocked=1');
        exit;
    }

    // Aktualizace role v session, pokud ji admin právě změnil
    $_SESSION['role'] = $currentUser['role'];
}

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\PaperController;
use App\Controllers\AdminController;
use App\Controllers\ReviewController;

// 2. Read the requested route (default to 'home' if ?page is missing)
$page = $_GET['page'] ?? 'home';

// 3. Whitelist routing: map allowed route names to [ControllerClass, 'methodName']
$routes = [
    'home'           => [HomeController::class, 'home'], 
    'publications'  => [HomeController::class, 'index'], 
    'login'          => [AuthController::class, 'login'],
    'register'       => [AuthController::class, 'register'],
    'logout'         => [AuthController::class, 'logout'],
    'my_papers'      => [PaperController::class, 'myPapers'],
    'paper_create'   => [PaperController::class, 'create'],
    'paper_edit'     => [PaperController::class, 'edit'],
    'paper_delete'   => [PaperController::class, 'delete'],
    'paper_download' => [PaperController::class, 'download'],
    'admin_panel'    => [AdminController::class, 'admin_panel'],
    'admin_user_role'  => [AdminController::class, 'changeRole'],
    'admin_user_block' => [AdminController::class, 'toggleBlock'],
    'admin_papers'     => [AdminController::class, 'papers'],
    'my_reviews'    => [ReviewController::class, 'myReviews'],
    'review_submit' => [ReviewController::class, 'submit'],
    'admin_assign_reviewer'=> [AdminController::class, 'assignReviewer'],
    'paper_detail' => [PaperController::class, 'detail'],
    'admin_decide_paper' => [AdminController::class, 'decidePaper'],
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