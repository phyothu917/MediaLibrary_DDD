<?php

namespace App\Repository;
use App\Repository\BaseRepository;
use PDO;
use App\Contract\UserInterface;

class UserRepository extends BaseRepository implements UserInterface
{
    protected string $getByIdProcedure = 'sp_get_user_by_id';

    protected string $getAllProcedure = 'sp_get_all_users';

    protected string $countProcedure = 'sp_count_users';

    public function createUser(
        string $userName,
        string $email,
        string $password,
    ): bool {
        return $this->call('sp_create_user', [
            $userName,
            $email,
            $password,
        ])->rowCount() > 0;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->call('sp_find_user_by_email', [$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
?>
