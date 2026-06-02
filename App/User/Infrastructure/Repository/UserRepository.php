<?php

namespace App\User\Infrastructure\Repository;
use App\Shared\Infrastructure\BaseRepository;
use PDO;
use App\User\Domain\Entity\User;
use App\User\Infrastructure\Mapper\UserMapper;
use App\user\Domain\Repository\UserInterface;

class UserRepository extends BaseRepository implements UserInterface
{
    protected string $getByIdProcedure = 'sp_get_user_by_id';

    protected string $getAllProcedure = 'sp_get_all_users';

    protected string $countProcedure = 'sp_count_users';

    protected string $createProcedure = 'sp_create_user';
    protected string $updateProcedure = 'sp_update_user';
    protected string $deleteProcedure = 'sp_delete_user';

    private UserMapper $mapper;

    public function __construct(PDO $db, UserMapper $mapper)
    {
        parent::__construct($db);
        $this->mapper = $mapper;
    }

    protected function map(array $row): User
    {
        return $this->mapper->fromArray($row);
    }

    public function createUser(User $user): bool
    {
        return $this->create($this->mapper->toArray($user));
    }

    public function updateUser(int $id, array $data): bool
    {
        return $this->update($id, $data);
    }

    public function deleteUser(int $id): bool
    {
        return $this->delete($id);
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->call('sp_find_user_by_email', [$email]);

        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $row ? $this->map($row) : null;
    }
}
?>
