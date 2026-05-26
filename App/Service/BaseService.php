<?php

namespace App\Service;
//use App\Contract\BaseRepositoryInterface;
//use App\Repository\BaseCatalogRepository;
//use inc\Database;
/**
 * Base service class
 * Only provides reusable helper methods
 * Does NOT change existing service logic
 */
abstract class BaseService
{
    protected function clean(?string $v): ?string
    {
        $v = trim((string) $v);
        return $v === '' ? null : $v;
    }

    protected function page($v): int
    {
        $v = filter_var($v, FILTER_VALIDATE_INT);
        return $v === false || $v < 1 ? 1 : $v;
    }

    protected function paginate(int $total, int $page, int $limit = 8): array
    {
        $pages = max(1, ceil($total / $limit));

        return [
            'limit' => $limit,
            'offset' => ($page - 1) * $limit,
            'page' => min($page, $pages),
            'pages' => $pages,
        ];
    }
}
?>
