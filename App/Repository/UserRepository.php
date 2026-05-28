<?php

namespace App\Repository;
use App\Repository\BaseRepository;
use PDO;
use App\Contract\UserInterface;
use App\Model\User;

class UserRepository extends BaseRepository implements UserInterface
{
    protected string $getByIdProcedure = 'sp_get_user_by_id';

    protected string $getAllProcedure = 'sp_get_all_users';

    protected string $countProcedure = 'sp_count_users';

    protected string $createProcedure = 'sp_create_user';
    protected string $updateProcedure = 'sp_update_user';
    protected string $deleteProcedure = 'sp_delete_user';

    /**
     * Convert database row into User model
     */
    protected function map(array $row): User
    {
        return User::fromArray($row);
    }

    public function createUser(User $user): bool
    {
        return $this->create($user);
    }

    public function updateUser(int $id, User $user): bool
    {
        return $this->update($id, $user);
    }

    public function deleteUser(int $id): bool
    {
        return $this->delete($id);
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->call('sp_find_user_by_email', [$email]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? User::fromArray($row) : null;
    }
}
?>
