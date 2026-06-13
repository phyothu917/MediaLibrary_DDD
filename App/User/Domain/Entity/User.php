<?php
namespace App\User\Domain\Entity;

use App\User\Domain\ValueObject\Email;

class User
{
    private ?int $id;
    private string $username;
    private Email $email;
    private string $passwordHash;
    private string $role;

    public function __construct(
        ?int $id,
        string $username,
        Email $email,
        string $passwordHash,
        string $role = 'user',
    ) {
        // default role
        $this->id = $id;
        $this->changeUsername($username);
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->role = $role;
    }

    public static function register(
        string $username,
        Email $email,
        string $passwordHash,
    ): self {
        return new self(null, $username, $email, $passwordHash);
    }

    public function changeUsername(string $username): void
    {
        $username = trim($username);

        if ($username === '') {
            throw new \InvalidArgumentException('Username required');
        }

        if (strlen($username) < 3) {
            throw new \InvalidArgumentException('Min 3 characters');
        }

        if (!preg_match('/^[a-zA-Z ]+$/', $username)) {
            throw new \InvalidArgumentException('Invalid format');
        }

        $this->username = strtolower($username);
    }

    public function changeEmail(Email $email): void
    {
        $this->email = $email;
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    public function authenticate(string $password): void
    {
        if (!password_verify($password, $this->passwordHash)) {
            throw new \DomainException('Invalid credentials');
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getEmail(): string
    {
        return $this->email->value();
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
