<?php

namespace App\Model;

class User
{
    private ?int $id;
    private string $username;
    private string $email;
    private string $passwordHash;

    public function __construct(
        ?int $id,
        string $username,
        string $email,
        string $passwordHash,
    ) {
        $this->id = $id;
        $this->changeUsername($username);
        $this->changeEmail($email);

        $this->passwordHash = $passwordHash;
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
        return $this->email;
    }

    // NEVER expose password directly in real systems

    public function changeUsername(string $username): void
    {
        $username = trim($username);

        if ($username === '') {
            throw new \InvalidArgumentException('Username is required');
        }

        if (strlen($username) < 3) {
            throw new \InvalidArgumentException(
                'Username must be at least 3 characters',
            );
        }

        if (!preg_match('/^[a-zA-Z ]+$/', $username)) {
            throw new \InvalidArgumentException('Invalid username format');
        }

        $this->username = strtolower($username);
    }

    public function changeEmail(string $email): void
    {
        $email = trim($email);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email');
        }

        $this->email = strtolower($email);
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    /** DB Mapping */
    public static function fromArray(array $data): self
    {
        return new self(
            (int) $data['id'],
            $data['username'],
            $data['email'],
            $data['password_hash'], // must be hashed password from DB
        );
    }

    /** Password Verification */
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    /** Convert User object to array / Controlled Output */
    public function toArray(): array
    {
        return [
            'username' => $this->username,
            'email' => $this->email,
            'password_hash' => $this->passwordHash,
        ];
    }
}
?>
