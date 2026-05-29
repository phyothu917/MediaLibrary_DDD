<?php

namespace App\DTO\Response;

class UserResponseDTO
{
    public function __construct(
        public int $id,
        public string $username,
        public string $email,
    ) {}
}
