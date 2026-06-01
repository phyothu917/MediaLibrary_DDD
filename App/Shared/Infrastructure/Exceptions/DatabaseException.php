<?php

namespace App\Shared\Infrastructure\Exceptions;

class DatabaseException extends AppException
{
    protected int $statusCode = 500;
}
