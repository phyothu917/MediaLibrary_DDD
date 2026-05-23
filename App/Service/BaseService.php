<?php

namespace App\Service;
use App\Contract\BaseRepositoryInterface;
use App\Repository\BaseCatalogRepository;
use inc\Database;
/**
 * Base service class
 * Only provides reusable helper methods
 * Does NOT change existing service logic
 */
abstract class BaseService
{
    /**
     * Clean string safely
     */
    protected function clean(?string $value): ?string
    {
        $value = trim((string)$value);

        return $value === '' ? null : $value;
    }

    /**
     * Validate page number safely
     */
    protected function page(mixed $value): int
    {
        $value = filter_var($value, FILTER_VALIDATE_INT);

        return ($value === false || $value < 1) ? 1 : $value;
    }

     protected function buildPagination(int $totalItems, int $currentPage): array
    {
        $itemsPerPage = 8;

        $totalPages = max(1, (int) ceil($totalItems / $itemsPerPage));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset = ($currentPage - 1) * $itemsPerPage;
        return [
            'limit' => $itemsPerPage,
            'offset' => $offset,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
        ];
    }
}