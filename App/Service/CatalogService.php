<?php

namespace App\Service;

use App\Contract\CatalogRepositoryInterface;
use App\Exceptions\NotFoundException;
//use App\Repository\CatalogRepository;
//use inc\Database;

/*
 * Handles catalog business logic and orchestration.
 * Does NOT directly talk to DB.
 * Only uses Repository.
 */
class CatalogService extends BaseService
{
    private CatalogRepositoryInterface $repo;
    public function __construct(CatalogRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getCatalogPage(array $query): array
    {
        $section = $this->clean($query['cat'] ?? null);
        $search = $this->clean($query['s'] ?? null);
        $page = $this->page($query['pg'] ?? 1);

        $total = $this->repo->count([
            'search' => $search,
            'category' => $section,
        ]);
        $pagination = $this->paginate($total, $page);

        $catalog = $this->getCatalogData(
            $search,
            $section,
            $pagination['limit'],
            $pagination['offset'],
        );

        return [
            'catalog' => $catalog,
            'pageTitle' => $this->buildPageTitle($section),
            'currentPage' => $pagination['page'],
            'totalPages' => $pagination['pages'],
            'section' => $section,
            'search' => $search,
            'queryString' => $this->buildQueryString($section, $search),
        ];
    }

    public function getHomePageData(): array
    {
        return [
            'random' => $this->repo->getRandomCatalog(),
            'pageTitle' => 'Media Library',
            'section' => 'home',
        ];
    }

    private function buildPageTitle(?string $section): string
    {
        return $section ? ucfirst($section) : 'Catalog';
    }

    private function buildQueryString(?string $section, ?string $search): string
    {
        $params = [];

        if ($section !== null) {
            $params[] = 'cat=' . urlencode($section);
        }

        if ($search !== null) {
            $params[] = 's=' . urlencode($search);
        }

        return implode('&', $params);
    }

    private function getCatalogData($search, $section, $limit, $offset): array
    {
        if ($search && $section) {
            return $this->repo->getSearchCatalog(
                $search,
                $section,
                $limit,
                $offset,
            );
        }

        if ($search) {
            return $this->repo->getSearchCatalog(
                $search,
                null,
                $limit,
                $offset,
            );
        }

        if ($section) {
            return $this->repo->getCategoryCatalog($section, $limit, $offset);
        }

        return $this->repo->getAll($limit, $offset);
    }

    public function getCatalogItem(int $id): ?array
    {
        $item = $this->repo->getById($id);

    if (!$item) {
        throw new NotFoundException("Catalog item not found");
    }

    return $item;
    }
}
?>
