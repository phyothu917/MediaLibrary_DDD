<?php

namespace App\User\Application\DTO\Request;

class UserLoginDTO
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}
