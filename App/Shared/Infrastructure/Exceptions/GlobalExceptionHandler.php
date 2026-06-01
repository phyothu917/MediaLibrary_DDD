<?php

namespace App\Shared\Infrastructure\Exceptions;

use App\Shared\Infrastructure\Exceptions\AppException;
use Throwable;

class GlobalExceptionHandler
{
    public static function handle(Throwable $e): void
    {
        $code = $e instanceof AppException ? $e->getStatusCode() : 500;
        $message = $e->getMessage();
        $errors = $e instanceof AppException ? $e->getErrors() : [];

        if (self::isApiRequest()) {
            self::jsonResponse($message, $code, $errors);
        } else {
            self::viewResponse($code, $message, $errors);
        }
    }

    private static function isApiRequest(): bool
    {
        return isset($_SERVER['HTTP_ACCEPT']) &&
            str_contains($_SERVER['HTTP_ACCEPT'], 'application/json');
    }

    private static function jsonResponse(
        string $message,
        int $code,
        array $errors,
    ): void {
        http_response_code($code);
        header('Content-Type: application/json');

        echo json_encode([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ]);

        exit();
    }

    private static function viewResponse(
        int $code,
        string $message,
        array $errors,
    ): void {
        http_response_code($code);

        $code = $code;
        $message = $message;
        $errors = $errors;

        require BASE_PATH . '/view/errors/error.php';

        exit();
    }
}
