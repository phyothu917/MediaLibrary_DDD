<?php

namespace App\User\Presentation\Controller;

use App\Shared\Presentation\BaseController;

use App\User\Presentation\Request\LoginRequest;
use App\User\Presentation\Request\RegisterUserRequest;

use App\Shared\Infrastructure\Exceptions\AuthenticationException;

use App\User\Application\UseCase\LoginUser;
use App\User\Application\UseCase\RegisterUser;

class AuthController extends BaseController
{
    private LoginUser $loginUser;
    private RegisterUser $registerUser;

    public function __construct(
        LoginUser $loginUser,
        RegisterUser $registerUser,
    ) {
        $this->loginUser = $loginUser;
        $this->registerUser = $registerUser;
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
            $responseUser = $this->loginUser->execute($dto);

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

        $this->registerUser->execute($dto);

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
