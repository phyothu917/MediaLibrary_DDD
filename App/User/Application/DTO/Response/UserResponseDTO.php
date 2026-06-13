<?php

namespace App\User\Application\DTO\Response;

class UserResponseDTO
{
    public function __construct(
        public int $id,
        public string $username,
        public string $email,
        public string $role
    ) {}
}
