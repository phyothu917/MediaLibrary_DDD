<?php

namespace App\Shared\Infrastructure\Exceptions;

class UnauthorizedException extends AppException
{
    protected int $statusCode = 403;
}
