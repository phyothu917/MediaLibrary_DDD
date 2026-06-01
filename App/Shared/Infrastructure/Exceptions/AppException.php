<?php

namespace App\Shared\Infrastructure\Exceptions;

use Exception;

abstract class AppException extends Exception
{
    protected int $statusCode = 500;
    protected array $errors = [];

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
