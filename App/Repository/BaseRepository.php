<?php
namespace App\Repository;
use App\Contract\BaseRepositoryInterface;
use PDO;
use PDOStatement;
use App\Model\User;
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

    protected string $createProcedure;
    protected string $updateProcedure;
    protected string $deleteProcedure;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    protected function call(string $sp, array $params = []): PDOStatement
    {
        $placeholders = implode(',', array_fill(0, count($params), '?'));
        $stmt = $this->db->prepare("CALL {$sp}({$placeholders})");
        $stmt->execute($this->sanitizeParams(array_values($params)));
        return $stmt;
    }

    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    protected function sanitizeParams(array $params): array
    {
        return array_map(function ($value) {
            if (is_string($value)) {
                return trim($value);
            }
            return $value;
        }, $params);
    }

    abstract protected function map(array $row): mixed;

    protected function toArray(object $model): array
    {
        return $model->toArray();
    }

    public function create(object $model): bool
    {
        return $this->call(
            $this->createProcedure,
            $this->toArray($model),
        )->rowCount() > 0;
    }

    public function update(int $id, object $model): bool
    {
        return $this->call(
            $this->updateProcedure,
            array_merge([$id], $this->toArray($model)),
        )->rowCount() > 0;
    }

    public function delete(object $model): bool
    {
        return $this->call($this->deleteProcedure, [
            $model->getId(),
        ])->rowCount() > 0;
    }

    public function getById(int $id): mixed
    {
        $stmt = $this->call($this->getByIdProcedure, [$id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->map($row) : null;
    }

    public function getAll(int $limit = null, int $offset = 0): array
    {
        $stmt = $this->call($this->getAllProcedure, [$limit, $offset]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map([$this, 'map'], $rows);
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
