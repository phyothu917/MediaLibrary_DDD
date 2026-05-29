<?php

namespace App\Exceptions;

class UnauthorizedException extends AppException
{
    protected int $statusCode = 403;
}
