<?php

namespace App\Controller;

use App\Controller\BaseController;
use App\Service\UserService;

use App\Request\LoginRequest;
use App\Request\RegisterUserRequest;

use App\Exceptions\AuthenticationException;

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
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require BASE_PATH . '/view/auth/login.php';
            return;
        }

        $data = $this->post();

        // 1. VALIDATION → throw exception
        // 1. Validate
        if (!$request->validate($data)) {
            $errors = $request->errors();

            // IMPORTANT: stay on same page
            require BASE_PATH . '/view/auth/login.php';
            return;
        }

        // 2. DTO mapping
        $dto = $request->toDTO($data);

        try {
            // 3. SERVICE CALL (NO response checking anymore)
            $responseUser = $this->service->login($dto);

        $_SESSION['user'] = [
            'id' => $responseUser->id,
            'username' => $responseUser->username,
            'email' => $responseUser->email,
        ];

            $this->redirect('index.php?page=home');
        } catch (AuthenticationException $e) {
            // Handle exceptions (e.g., authentication failure)
            $error = $e->getMessage();
            require BASE_PATH . '/view/auth/login.php';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */
    public function register(RegisterUserRequest $request): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require BASE_PATH . '/view/auth/register.php';
            return;
        }

        $data = $this->post();

        if (!$request->validate($data)) {
            $errors = $request->errors();
            require BASE_PATH . '/view/auth/register.php';
            return;
        }

        $dto = $request->toDTO($data);

        $this->service->register($dto);

        $_SESSION['success'] = 'Registration successful';

        $this->redirect('index.php?page=login');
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
