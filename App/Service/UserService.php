<?php

namespace App\Service;

use App\Contract\UserInterface;

use App\Mapper\UserMapper;
use App\DTO\Request\UserRegisterDTO;
use App\DTO\Request\UserLoginDTO;

use App\DTO\Response\UserResponseDTO;

use App\Exceptions\AuthenticationException;
use App\Exceptions\ValidationException;
use App\Model\User;

class UserService
{
    private UserInterface $repo;
    private UserMapper $mapper;

    public function __construct(UserInterface $repo, UserMapper $mapper)
    {
        $this->repo = $repo;
        $this->mapper = $mapper;
    }

    public function register(UserRegisterDTO $dto): UserResponseDTO
    {
        if ($this->repo->findByEmail($dto->email)) {
            throw new ValidationException('Email already exists', [
                'email' => ['Email already exists'],
            ]);
        }

        $hashed = password_hash($dto->password, PASSWORD_BCRYPT);

        $userModel = $this->mapper->toModel($dto, $hashed);
        //$this->repo->createUser($userModel);

        $createdUser = $this->repo->createUser($userModel);
        if (!$createdUser) {
            throw new \RuntimeException('Registration failed');
        }

        $savedUser = $this->repo->findByEmail($dto->email);

        return $this->mapper->toResponse($savedUser);
    }

    public function login(UserLoginDTO $dto): UserResponseDTO
    {
        $user = $this->repo->findByEmail($dto->email);

        if (!$user) {
            throw new AuthenticationException('Invalid email or password');
        }

        if (!$user->verifyPassword($dto->password)) {
            throw new AuthenticationException('Invalid email or password');
        }

        return $this->mapper->toResponse($user);
    }
}
