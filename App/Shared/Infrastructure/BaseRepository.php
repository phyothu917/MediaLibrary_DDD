<?php
namespace App\Shared\Infrastructure;
use App\Shared\Domain\Repository\BaseRepositoryInterface;
use PDO;
use PDOStatement;
use App\Shared\Infrastructure\Exceptions\DatabaseException;
use PDOException;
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
        return $this->safeExecute(function () use ($sp, $params) {
            $params = array_values($params);

            $placeholders = '';
            if (count($params) > 0) {
                $placeholders = implode(
                    ',',
                    array_fill(0, count($params), '?'),
                );
            }

            $sql = "CALL {$sp}({$placeholders})";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            return $stmt;
        });
    }

    protected function query(string $sql, array $params = []): PDOStatement
    {
        return $this->safeExecute(function () use ($sql, $params) {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        });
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

    protected function safeExecute(callable $callback)
    {
        try {
            return $callback();
        } catch (PDOException $e) {
            // Log real error internally (optional but recommended)
            throw new DatabaseException($e->getMessage());

            //throw new DatabaseException('Database operation failed');
        }
    }

    abstract protected function map(array $row): mixed;

    public function create(array $params): bool
    {
        $stmt = $this->call($this->createProcedure, $params);

        return $stmt->rowCount() > 0;
    }

    public function update(int $id, array $params): bool
    {
        $stmt = $this->call(
            $this->updateProcedure,
            array_merge([$id], $params),
        );

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->call($this->deleteProcedure, [$id]);

        return $stmt->rowCount() > 0;
    }

    public function getById(int $id): mixed
    {
        $stmt = $this->call($this->getByIdProcedure, [$id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function getAll(int $limit = null, int $offset = 0): array
    {
        $stmt = $this->safeExecute(function () use ($limit, $offset) {
            return $this->call($this->getAllProcedure, [$limit, $offset]);
        });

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
