<?php

namespace App\Service;

use App\Contract\UserInterface;
use App\Model\User;

class UserService
{
    private UserInterface $repo;

    public function __construct(UserInterface $repo)
    {
        $this->repo = $repo;
    }

    public function register(array $data): array
    {
        // check email exists
        if ($this->repo->findByEmail($data['email'])) {
            return [
                'success' => false,
                'message' => 'Email already exists',
                'errors' => ['email' => ['Email already exists']],
                'data' => null,
            ];
        }

        // validate + hash password HERE (Service responsibility)
        $username = $data['username'];
        $email = $data['email'];
        $passwordHash = password_hash($data['password'], PASSWORD_BCRYPT);

        // create USER OBJECT (NOT raw password hashing here)
        $user = new User(
            null,
            $data['username'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
        );

        $ok = $this->repo->createUser($user);

        return [
            'success' => $ok,
            'message' => $ok
                ? 'Registration successful'
                : 'Registration failed',
            'errors' => [],
            'data' => null,
        ];
    }

    public function login(array $data): array
    {
        $user = $this->repo->findByEmail($data['email']);

        if (!$user || !$user->verifyPassword($data['password'])) {
            return [
                'success' => false,
                'message' => 'Invalid email or password',
                'errors' => ['general' => ['Invalid email or password']],
                'data' => null,
            ];
        }

        return [
            'success' => true,
            'message' => 'Login successful',
            'errors' => [],
            'data' => $user, // NOT full object
        ];
    }
}
