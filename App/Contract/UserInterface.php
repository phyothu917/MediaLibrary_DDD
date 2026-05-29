<?php
namespace App\Contract;
use App\Model\User;
interface UserInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email): ?User;

    public function createUser(array $data): bool;
}
?>
