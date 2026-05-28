<?php

use Dotenv\Dotenv;
use inc\Database;

use App\Service\CatalogService;
use App\Service\FormatService;
use App\Service\UserService;
use App\Validation\Validator;

use App\Repository\UserRepository;
use App\Repository\CatalogRepository;

use App\Controller\CatalogController;
use App\Controller\DetailsController;
use App\Controller\SuggestController;
use App\Controller\AuthController;

use App\Request\LoginRequest;
use App\Request\RegisterUserRequest;

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

require_once BASE_PATH . '/vendor/autoload.php';

session_start();

/* Load ENV */
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

/* DB Connection */
$database = new Database();
$db = $database->getConnection();

/* REPOSITORIES */
$catalogRepo = new CatalogRepository($db);
$userRepo = new UserRepository($db);

/* SERVICES */
$catalogService = new CatalogService($catalogRepo);
$formatService = new FormatService();

$validator = new Validator();
$userService = new UserService($userRepo, $validator);

$controller = new DetailsController($catalogService);

/* =========================
   Service Map
========================= */
$services = [
    'catalog' => $catalogService,
    'format' => $formatService,
    'user' => $userService,
];

/* =========================
   ROUTE MAP (CLEAN & DYNAMIC)
========================= */

$routes = [
    'home' => [CatalogController::class, 'home', 'catalog'],
    'catalog' => [CatalogController::class, 'index', 'catalog'],
    'details' => [DetailsController::class, 'show', 'catalog'],

    'suggest' => [SuggestController::class, 'index', 'format'],

    'login' => [AuthController::class, 'login', 'user'],
    // 'login.post' => [AuthController::class, 'login', 'user'],

    'register' => [AuthController::class, 'register', 'user'],
    // 'register.post' => [AuthController::class, 'register', 'user'],

    'logout' => [AuthController::class, 'logout', 'user'],
];

/* =========================
 GET ROUTE & Route execution
========================= */
$page = $_GET['page'] ?? 'home';


if (isset($routes[$page])) {
    [$controllerClass, $method, $serviceKey] = $routes[$page];

    $service = $services[$serviceKey] ?? null;

    $controller = $service
        ? new $controllerClass($service)
        : new $controllerClass();

    $request = null;

    if ($controllerClass === AuthController::class) {
        $request = match ($method) {
            'register' => new RegisterUserRequest(),

            'login' => new LoginRequest(),

            default => null,
        };
    }

    if ($request) {
        $controller->$method($request);
    } else {
        $controller->$method();
    }

    exit();
}

/* =========================
   404 FALLBACK
========================= */
http_response_code(404);

echo json_encode([
    'success' => false,
    'message' => 'Route not found',
]);
exit();
?>
