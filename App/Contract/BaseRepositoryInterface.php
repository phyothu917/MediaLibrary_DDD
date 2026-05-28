<?php
namespace App\Contract;
use App\Model\User;
/**
 * Base interface for all repository classes
 * Provides common data access patterns
 */

interface BaseRepositoryInterface
{
    public function create(object $model): bool;

    public function update(int $id, object $model): bool;

    public function delete(object $model): bool;
    /**
     * Get a single record by ID
     */
    public function getById(int $id): mixed;

    /**
     * Get total record count (with optional filters)
     */
    public function count(array $params = []): int;

    /**
     * Get all records with optional pagination
     */
    public function getAll(int $limit = null, int $offset = 0): array;
}
