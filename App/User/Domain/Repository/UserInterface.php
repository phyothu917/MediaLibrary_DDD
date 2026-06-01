<?php
namespace App\User\Domain\Repository;
use App\Shared\Domain\Repository\BaseRepositoryInterface;
use App\User\Domain\Entity\User;
interface UserInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email): ?User;

    public function createUser(User $user): bool;
}
?>
