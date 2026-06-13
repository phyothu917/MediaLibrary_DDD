<?php

namespace App\User\Infrastructure\Mapper;

use App\User\Domain\Entity\User;
use App\User\Application\DTO\Response\UserResponseDTO;
use App\User\Application\DTO\Request\UserRegisterDTO;
use App\User\Domain\ValueObject\Email;

class UserMapper
{
    public function fromArray(array $row): User
    {
        return new User(
            (int) $row['id'],
            $row['username'],
            new Email($row['email']), // Value Object for email
            $row['password_hash'],
            $row['role'] ?? 'user' // default to 'user' if role is not set
        );
    }

    public function toResponse(User $user): UserResponseDTO
    {
        return new UserResponseDTO(
            $user->getId(),
            $user->getUsername(),
            $user->getEmail(),
            $user->getRole()
        );
    }

    public function toModel(UserRegisterDTO $dto, string $hashedPassword): User
    {
        return new User(
            null,
            $dto->username,
            new Email($dto->email),
            $hashedPassword,
            $dto->role ?? 'user'
        );
    }

    public function toArray(User $user): array
    {
        return [
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'password_hash' => $user->getPasswordHash(),
            'role' => $user->getRole(),
        ];
    }
}
