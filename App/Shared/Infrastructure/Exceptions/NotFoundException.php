<?php

namespace App\Shared\Infrastructure\Exceptions;

class NotFoundException extends AppException
{
    protected int $statusCode = 404;
}
