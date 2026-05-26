<?php
namespace App\Repository;
use App\Contract\BaseRepositoryInterface;
use PDO;
use PDOStatement;
/**
 * Handles catalog database operations using PDO
 * and communicates with stored procedures.
 */

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected PDO $db;

    protected string $getByIdProcedure;

    protected string $getAllProcedure;

    protected string $countProcedure;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    protected function call(string $sp, array $params = []): PDOStatement
    {
        $placeholders = implode(',', array_fill(0, count($params), '?'));
        $stmt = $this->db->prepare("CALL {$sp}({$placeholders})");
        $stmt->execute(array_values($params));
        return $stmt;
    }

    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function getById(int $id): ?array
    {
        return $this->call($this->getByIdProcedure, [$id])->fetch(
            PDO::FETCH_ASSOC,
        ) ?:
            null;
    }

    public function getAll(int $limit = null, int $offset = 0): array
    {
        return $this->call($this->getAllProcedure, [$limit, $offset])->fetchAll(
            PDO::FETCH_ASSOC,
        );
    }

    public function count(array $params = []): int
    {
        $params = array_map(fn($v) => $v === '' ? null : $v, $params);

        return (int) $this->call(
            $this->countProcedure,
            array_values($params),
        )->fetchColumn();
    }
}
?>
