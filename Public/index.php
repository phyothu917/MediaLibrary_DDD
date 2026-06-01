<?php

use Dotenv\Dotenv;
use App\Shared\Infrastructure\Database\Database;

use App\Format\Application\Service\FormatService;

use App\User\Application\UseCase\LoginUser;
use App\User\Application\UseCase\RegisterUser;

use App\User\Infrastructure\Repository\UserRepository;
use App\Catalog\Infrastructure\Repository\CatalogRepository;

use App\Catalog\Presentation\Controller\CatalogController;
use App\Catalog\Presentation\Controller\DetailsController;
use App\Format\Presentation\Controller\SuggestController;
use App\User\Presentation\Controller\AuthController;

use App\User\Presentation\Request\LoginRequest;
use App\User\Presentation\Request\RegisterUserRequest;

use App\User\Infrastructure\Mapper\UserMapper;


use App\Shared\Infrastructure\Exceptions\GlobalExceptionHandler;

use App\Catalog\Application\UseCase\GetCatalogPage;
use App\Catalog\Application\UseCase\GetCatalogItem;
use App\Catalog\Application\UseCase\GetHomePage;

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

require_once BASE_PATH . '/vendor/autoload.php';

session_start();
set_exception_handler([GlobalExceptionHandler::class, 'handle']);
/* Load ENV */
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

/* DB Connection */
$database = new Database();
$db = $database->getConnection();

$userMapper = new UserMapper();

/* REPOSITORIES */
$catalogRepo = new CatalogRepository($db);
$userRepo = new UserRepository($db, $userMapper);

/* SERVICES */
$getCatalogPage = new GetCatalogPage($catalogRepo);
$getCatalogItem = new GetCatalogItem($catalogRepo);
$getHomePage = new GetHomePage($catalogRepo);
$formatService = new FormatService();

$loginUser = new LoginUser($userRepo, $userMapper);
$registerUser = new RegisterUser($userRepo, $userMapper);


/* =========================
   Service Map
========================= */
$services = [
    'catalog' => $getCatalogPage,
    'format' => $formatService,
    'user' => [
        'login' => $loginUser,
        'register' => $registerUser,
    ],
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

    [$controllerClass, $method, $serviceKey] = $routes[$page];

    switch ($controllerClass) {
        case AuthController::class:
            $controller = new AuthController($loginUser, $registerUser);

            $request = match ($method) {
                'login' => new LoginRequest(),
                'register' => new RegisterUserRequest(),
                default => null,
            };
            break;

        case CatalogController::class:
            $controller = new CatalogController($getHomePage,
    $getCatalogPage);
            $request = null;
            break;

        case DetailsController::class:
            $controller = new DetailsController($getCatalogItem);
            $request = null;
            break;

        case SuggestController::class:
            $controller = new SuggestController($formatService);
            $request = null;
            break;

        default:
            $controller = new $controllerClass();
            $request = null;
            break;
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
