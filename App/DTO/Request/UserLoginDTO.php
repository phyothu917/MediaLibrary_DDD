<?php

namespace App\DTO\Request;

class UserLoginDTO
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}
