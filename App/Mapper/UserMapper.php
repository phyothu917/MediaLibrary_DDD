<?php

namespace App\Mapper;

use App\Model\User;
use App\DTO\Response\UserResponseDTO;
use App\DTO\Request\UserRegisterDTO;

class UserMapper
{
    public function fromArray(array $row): User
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

    public function toModel(UserRegisterDTO $dto, string $hashedPassword): User
    {
        return new User(null, $dto->username, $dto->email, $hashedPassword);
    }

    public function toArray(User $user): array
    {
        return [
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'password_hash' => $user->getPasswordHash(),
        ];
    }
}
