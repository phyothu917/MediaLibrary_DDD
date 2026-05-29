<?php

namespace App\Mapper;

use App\Model\User;
use App\DTO\Response\UserResponseDTO;
use App\DTO\Request\UserRegisterDTO;

class UserMapper
{
    public function toModel(array $row): User
    {
        return new User(
            (int) $row['id'],
            $row['username'],
            $row['email'],
            $row['password_hash'],
        );
    }

    public function toResponse(User $user): UserResponseDTO
    {
        return new UserResponseDTO(
            $user->getId(),
            $user->getUsername(),
            $user->getEmail(),
        );
    }

    public function toRegisterArray(
        UserRegisterDTO $dto,
        string $hashedPassword,
    ): array {
        return [
            'username' => $dto->username,
            'email' => $dto->email,
            'password_hash' => $hashedPassword,
        ];
    }
}
