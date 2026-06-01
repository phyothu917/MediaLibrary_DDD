<?php

namespace App\Shared\Infrastructure\Exceptions;

class AuthenticationException extends AppException
{
    protected int $statusCode = 401;
}