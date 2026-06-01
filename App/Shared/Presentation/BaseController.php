<?php

namespace App\Shared\Presentation;

/**
 * Base controller for shared controller utilities
 * (Optional helpers only — not forced to use)
 */
abstract class BaseController
{
    /**
     * Render a view with optional data
     */
    protected function view(string $view, array $data = []): void
    {
        if (!empty($data)) {
            extract($data);
        }

        //$page = $_GET['page'] ?? 'home';

        require_once BASE_PATH . '/view/ItemView.php';

        require BASE_PATH . '/view/' . $view . '.php';
    }

    /**
     * JSON response helper (for APIs)
     */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);

        header('Content-Type: application/json');

        echo json_encode($data);

        exit();
    }

    /**
     * Safe redirect helper (OPTIONAL – you can ignore it)
     */
    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit();
    }

    /**
     * Get GET parameter safely
     */
    protected function get(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }

    /**
     * Get POST parameter safely
     */
    // protected function post(string $key, $default = null)
    // {
    //     return $_POST[$key] ?? $default;
    // }
    protected function post(): array
    {
        return $_POST ?? [];
    }

    protected function error(
        int $code,
        string $message,
        array $errors = [],
    ): void {
        http_response_code($code);

        $code = $code;
        $message = $message;
        $errors = $errors;

        require BASE_PATH . '/view/errors/error.php';
        exit();
    }
}
