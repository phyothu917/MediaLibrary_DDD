<?php
namespace App\Contract;
use App\Contract\BaseRepositoryInterface;

interface UserInterface extends BaseRepositoryInterface
{
    public function createUser(
        string $username,
        string $email,
        string $password,
    ): bool;

    public function findByEmail(string $email): ?array;
}
?>
