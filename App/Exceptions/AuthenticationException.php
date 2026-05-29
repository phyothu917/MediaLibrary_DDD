<?php

namespace App\Exceptions;

class AuthenticationException extends AppException
{
    protected int $statusCode = 401;
}