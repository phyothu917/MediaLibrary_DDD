<?php

namespace App\Exceptions;

class NotFoundException extends AppException
{
    protected int $statusCode = 404;
}
