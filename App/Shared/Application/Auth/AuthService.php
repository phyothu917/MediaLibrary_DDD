<?php
namespace App\Shared\Application\Auth;

class AuthService
{
    public function user(): ?array
    {
        $this->startSession();
        return $_SESSION['user'] ?? null;
    }

    public function id(): ?int
    {
        return $this->user()['id'] ?? null;
    }

    public function isLoggedIn(): bool
    {
        return $this->id() !== null;
    }

    public function isAdmin(): bool
    {
        return ($this->user()['role'] ?? null) === 'admin';
    }

    public function requireLogin(): void
    {
        if (!$this->isLoggedIn()) {
            header('Location: index.php?page=login');
            exit();
        }
    }

    public function requireAdmin(): void
    {
        if (!$this->isAdmin()) {
            header('Location: index.php?page=403');
            exit();
        }
    }

    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}
