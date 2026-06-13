<?php

namespace App\User\Presentation\Controller;

use App\Shared\Presentation\BaseController;
use App\User\Presentation\Request\LoginRequest;
use App\User\Presentation\Request\RegisterUserRequest;
use App\Shared\Infrastructure\Exceptions\AuthenticationException;
use App\User\Application\UseCase\LoginUser;
use App\User\Application\UseCase\RegisterUser;
use App\User\Domain\Entity\User;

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
    |-----------------------------
    | LOGIN
    |-----------------------------
    */
    public function login(LoginRequest $request): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require BASE_PATH . '/view/auth/login.php';
            return;
        }

        $data = $this->post();

        if (!$request->validate($data)) {
            $errors = $request->errors();
            require BASE_PATH . '/view/auth/login.php';
            return;
        }

        $dto = $request->toDTO($data);

        try {
            // ENTITY
            $user = $this->loginUser->execute($dto);

            $_SESSION['user'] = [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'role' => strtolower($user->role),
            ];

            // 1. ADMIN CHECK FIRST (IMPORTANT)
            if ($_SESSION['user']['role'] === 'admin') {
                header('Location: index.php?page=admin-reservations');
                exit();
            }

            // RESERVATION REDIRECT
            $redirect = $_SESSION['redirect_after_auth'] ?? null;

            if ($redirect) {
                unset($_SESSION['redirect_after_auth']);
                header('Location: ' . $redirect);
                exit();
            }

            $this->redirect('index.php?page=home');
        } catch (AuthenticationException $e) {
            $error = $e->getMessage();
            require BASE_PATH . '/view/auth/login.php';
        }
    }

    /*
    |-----------------------------
    | REGISTER
    |-----------------------------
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
            var_dump($errors);
            require BASE_PATH . '/view/auth/register.php';
            return;
        }

        $dto = $request->toDTO($data);

        try {
            $user = $this->registerUser->execute($dto);

            $_SESSION['user'] = [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
            ];

            // RESERVATION REDIRECT
            $redirect = $_SESSION['redirect_after_auth'] ?? null;

            if ($redirect) {
                unset($_SESSION['redirect_after_auth']);
                header('Location: ' . $redirect);
                exit();
            }

            $this->redirect('index.php?page=home');
        } catch (\Exception $e) {
            $error = $e->getMessage();
            require BASE_PATH . '/view/auth/register.php';
        }
    }

    /*
    |-----------------------------
    | LOGOUT
    |-----------------------------
    */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?page=home');
        exit();
    }
}
