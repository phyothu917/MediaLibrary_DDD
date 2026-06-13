<?php

use Dotenv\Dotenv;
use App\Shared\Infrastructure\Database\Database;

use App\Format\Application\Service\FormatService;
use App\Shared\Application\Auth\AuthService;

use App\User\Application\UseCase\LoginUser;
use App\User\Application\UseCase\RegisterUser;

use App\User\Infrastructure\Repository\UserRepository;
use App\Catalog\Infrastructure\Repository\CatalogRepository;

use App\Reservation\Infrastructure\Repository\ReservationRepository;

use App\Catalog\Presentation\Controller\CatalogController;
use App\Catalog\Presentation\Controller\DetailsController;
use App\Format\Presentation\Controller\SuggestController;
use App\User\Presentation\Controller\AuthController;

use App\Reservation\Presentation\Controller\ReservationController;
use App\Reservation\Presentation\Controller\AdminReservationController;

use App\User\Presentation\Request\LoginRequest;
use App\User\Presentation\Request\RegisterUserRequest;

use App\User\Infrastructure\Mapper\UserMapper;

use App\Shared\Infrastructure\Exceptions\GlobalExceptionHandler;

use App\Catalog\Application\UseCase\GetCatalogPage;
use App\Catalog\Application\UseCase\GetCatalogItem;
use App\Catalog\Application\UseCase\GetHomePage;

use App\Reservation\Application\UseCase\CreateReservation;
use App\Reservation\Application\UseCase\ApproveReservation;
use App\Reservation\Application\UseCase\RejectReservation;
use App\Reservation\Application\UseCase\GetPendingReservations;
use App\Reservation\Application\UseCase\GetReservationHistory;

use App\Reservation\Application\UseCase\GetUserReservations;


if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

require_once BASE_PATH . '/vendor/autoload.php';

session_start();
set_exception_handler([GlobalExceptionHandler::class, 'handle']);

function isAdmin(): bool
{
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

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

$reservationRepo = new ReservationRepository($db);

/* SERVICES */
$getCatalogPage = new GetCatalogPage($catalogRepo);
$getCatalogItem = new GetCatalogItem($catalogRepo);
$getHomePage = new GetHomePage($catalogRepo);
$formatService = new FormatService();

$approveReservation = new ApproveReservation($reservationRepo);
$rejectReservation = new RejectReservation($reservationRepo);
$getPendingReservations = new GetPendingReservations($reservationRepo);

$createReservation = new CreateReservation($reservationRepo);
$getUserReservations = new GetUserReservations($reservationRepo);
$history = new GetReservationHistory($reservationRepo);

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
    'reservation' => [
        'create' => $createReservation,
        'status' => $getUserReservations,
    ],

    'admin_reservation' => [
        'approve' => $approveReservation,
        'reject' => $rejectReservation,
        'pending' => $getPendingReservations,
        'history' => $history,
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

    'reservation-create' => [ReservationController::class, 'store'],
    'reservation-my' => [ReservationController::class, 'myReservations'],

    // Admin routes
    'admin-reservations' => [AdminReservationController::class, 'index'],
    'admin-approve' => [AdminReservationController::class, 'approve'],
    'admin-reject' => [AdminReservationController::class, 'reject'],
    'admin-reservation-history' => [
        AdminReservationController::class,
        'history',
    ],
];

/* =========================
 GET ROUTE & Route execution
========================= */
$page = $_GET['page'] ?? 'home';

/* -------------------------
   ADMIN ROUTE PROTECTION
--------------------------*/
$adminRoutes = ['admin-reservations', 'admin-approve', 'admin-reject'];

if (in_array($page, $adminRoutes) && !isAdmin()) {
    header('Location: index.php?page=login');
    exit();
}

if (!isset($routes[$page])) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Route not found',
    ]);
    exit();
}

[$controllerClass, $method] = $routes[$page];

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
        $controller = new CatalogController($getHomePage, $getCatalogPage);
        $request = null;
        break;

    case DetailsController::class:
        $controller = new DetailsController(
            $getCatalogItem,
            $getUserReservations,
        );
        $request = null;
        break;

    case SuggestController::class:
        $controller = new SuggestController($formatService);
        $request = null;
        break;

    // user reservation actions
    case ReservationController::class:
        $controller = new ReservationController(
            $createReservation,
            $getUserReservations,
                $authservice = new AuthService()
        );
        $request = null;
        break;

    case AdminReservationController::class:
        $controller = new AdminReservationController(
            $getPendingReservations,
            $approveReservation,
            $rejectReservation,
            $history,
        );
        $request = null;
        break;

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

?>
