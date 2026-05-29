<?php

namespace App\DTO\Request;

class UserRegisterDTO
{
    public function __construct(
        public string $username,
        public string $email,
        public string $password,
    ) {}
}
