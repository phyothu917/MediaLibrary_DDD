<?php

namespace App\Shared\Infrastructure\Exceptions;

class ValidationException extends AppException
{
    protected int $statusCode = 422;

    public function __construct(
        string $message = 'Validation failed',
        array $errors = [],
    ) {
        parent::__construct($message);
        $this->errors = $errors;
    }
}
