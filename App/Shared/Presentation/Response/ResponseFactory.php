<?php

namespace App\Shared\Presentation\Response;

class ResponseFactory
{
    public static function success(
        string $message,
        mixed $data = null,
    ): ApiResponse {
        return new ApiResponse(true, $message, $data);
    }

    public static function error(
        string $message,
        array $errors = [],
        int $code = 400,
    ): ApiResponse {
        return new ApiResponse(false, $message, null, $errors, $code);
    }
}
