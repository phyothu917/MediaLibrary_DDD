<?php

namespace App\Controller;

use App\Controller\BaseController;
use App\Service\UserService;
use App\Request\LoginRequest;
use App\Request\RegisterUserRequest;

class AuthController extends BaseController
{
    private UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */
    public function login(LoginRequest $request): void
    {
        $errors = [];

        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            //  echo "<pre>";
            //         var_dump($_POST);
            //         echo "</pre>";

            //         $isValid = $request->validate($_POST);

            //         echo "<pre>";
            //         var_dump($isValid);
            //         echo "</pre>";

            //         echo "<pre>";
            //         var_dump($request->errors());
            //         echo "</pre>";

            //         exit; // stop execution for debugging
            // GET ALL POST DATA
            $data = $this->post();

            // VALIDATION (FormRequest)
            $errors = $this->handleRequestValidation($request, $data);

            if ($errors) {
                require BASE_PATH . '/view/auth/login.php';
                return;
            }

            // SERVICE
            $result = $this->service->login($data);

            if ($result['success']) {
                $user = $result['data'];

                $_SESSION['user'] = [
                    'id' => $user->getId(),
                    'username' => $user->getUsername(),
                    'email' => $user->getEmail(),
                ];

                $this->redirect('index.php?page=home');
            }

            $errors = $result['errors'] ?? [];
        }

        require BASE_PATH . '/view/auth/login.php';
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */
    public function register(RegisterUserRequest $request): void
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // GET ALL POST DATA
            $data = $this->post();

            // VALIDATION
            $errors = $this->handleRequestValidation($request, $data);

            if ($errors) {
                require BASE_PATH . '/view/auth/register.php';
                return;
            }

            // SERVICE
            $result = $this->service->register($data);

            if ($result['success']) {
                $_SESSION['success'] = 'Registration successful. Please login.';

                $this->redirect('index.php?page=login');
            }

            $errors = $result['errors'] ?? [];
        }

        require BASE_PATH . '/view/auth/register.php';
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?page=home');
        exit();
    }
}
