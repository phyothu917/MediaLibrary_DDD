<?php
namespace App\Contract;
/**
 * Base interface for all repository classes
 * Provides common data access patterns
 */

interface BaseRepositoryInterface
{
    /**
     * Get a single record by ID
     */
    public function getById(int $id): ?array;

    /**
     * Get total record count (with optional filters)
     */
    public function count(array $filters = []): int;

    /**
     * Get all records with optional pagination
     */
    public function getAll(int $limit = null, int $offset = 0);
}
