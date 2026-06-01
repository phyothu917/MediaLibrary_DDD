<?php
namespace App\Shared\Domain\Repository;
/**
 * Base interface for all repository classes
 * Provides common data access patterns
 */

interface BaseRepositoryInterface
{
    public function create(array $params): bool;

    public function update(int $id, array $params): bool;

    public function delete(int $id): bool;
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
