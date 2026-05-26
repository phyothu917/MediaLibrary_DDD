<?php

namespace App\Service;
use App\Service\Validator;
use App\Contract\UserInterface;
use App\Model\User;

class UserService
{
    private Validator $validator;
    private UserInterface $repo;

    public function __construct(UserInterface $repo, Validator $validator)
    {
        $this->repo = $repo;
        $this->validator = $validator;
    }

    public function register(array $data): array
    {
        // reset validator errors (important if reused)
        $this->validator->reset();

        // 1. Validate model rules
        if (!$this->validator->validate($data, User::rules())) {
            return [
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->errors(),
                'data' => null,
            ];
        }

        // 2. Business rule validation
        if ($this->repo->findByEmail($data['email'])) {
            return [
                'success' => false,
                'message' => 'Validation failed',
                'errors' => [
                    'email' => ['Email already exists'],
                ],
                'data' => null,
            ];
        }
        // 3. Create user
        $ok = $this->repo->createUser(
            $data['username'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
        );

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
        // reset old errors
        $this->validator->reset();

        /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

        if (!$this->validator->validate($data, User::loginRules())) {
            return [
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->errors(),
                'data' => null,
            ];
        }

        /*
    |--------------------------------------------------------------------------
    | FIND USER
    |--------------------------------------------------------------------------
    */

        $user = $this->repo->findByEmail($data['email']);

        /*
    |--------------------------------------------------------------------------
    | INVALID CREDENTIALS
    |--------------------------------------------------------------------------
    */

        if (!$user || !password_verify($data['password'], $user['password'])) {
            return [
                'success' => false,
                'message' => 'Invalid email or password',
                'errors' => [
                    'general' => ['Invalid email or password'],
                ],
                'data' => null,
            ];
        }

        /*
    |--------------------------------------------------------------------------
    | SUCCESS
    |--------------------------------------------------------------------------
    */

        return [
            'success' => true,
            'message' => 'Login successful',
            'errors' => [],
            'data' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
            ],
        ];
    }
}
?>
