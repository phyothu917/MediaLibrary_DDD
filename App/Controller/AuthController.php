<?php

namespace App\Controller;
use App\Controller\BaseController;
use App\Service\UserService;

class AuthController extends BaseController
{
    private UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    private function input(array $keys): array
    {
        $data = [];

        foreach ($keys as $key) {
            $data[$key] = $_POST[$key] ?? null;
        }

        return $data;
    }

    public function login(): void
    {
        $errors = [];

        /*
    |--------------------------------------------------------------------------
    | SUCCESS MESSAGE FROM REGISTER
    |--------------------------------------------------------------------------
    */

        $success = $_SESSION['success'] ?? null;

        unset($_SESSION['success']);

        /*
    |--------------------------------------------------------------------------
    | FORM SUBMIT
    |--------------------------------------------------------------------------
    */

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->input(['email', 'password']);

            $result = $this->service->login($data);

            /*
        |--------------------------------------------------------------------------
        | SUCCESS LOGIN
        |--------------------------------------------------------------------------
        */

            if ($result['success']) {
                $_SESSION['user'] = $result['data'];

                $this->redirect('index.php?page=home');
            }

            /*
        |--------------------------------------------------------------------------
        | FAILED
        |--------------------------------------------------------------------------
        */

            $errors = $result['errors'] ?? [];
        }

        require BASE_PATH . '/view/auth/login.php';
    }

    public function register(): void
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->input([
                'username',
                'email',
                'password',
                'confirm_password',
            ]);

            $result = $this->service->register($data);

            /*
        | SUCCESS
        */
            if ($result['success']) {
                $_SESSION['success'] = 'Registration successful. Please login.';

                $this->redirect('index.php?page=login');
            }

            /*
        | FAILED
        */
            $errors = $result['errors'] ?? [];
        }

        require BASE_PATH . '/view/auth/register.php';
    }

    /**
     * Logout user
     */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?page=home');
        exit();
    }
}
