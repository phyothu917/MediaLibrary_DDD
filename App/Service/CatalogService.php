<?php

namespace App\Service;

use App\Contract\CatalogRepositoryInterface;
use App\Repository\CatalogRepository;
use inc\Database;

/*
 * Handles catalog business logic and orchestration.
 * Does NOT directly talk to DB.
 * Only uses Repository.
 */
class CatalogService extends BaseService
{
    private CatalogRepositoryInterface $repo;

    /*
     * Constructor with dependency injection
     */
    public function __construct(?CatalogRepositoryInterface $repo = null)
    {
        if ($repo === null) {
            $db = Database::getConnection();
            $repo = new CatalogRepository($db);
        }

        $this->repo = $repo;
    }

    /* =========================================================
     * HOME PAGE DATA
     * ========================================================= */
    public function getHomePageData(): array
    {
        return [
            'random' => $this->repo->getRandomCatalog(),
            'pageTitle' => 'Personal Media Library',
            'section' => 'catalog',
        ];
    }

    /* =========================================================
     * MAIN CATALOG PAGE ORCHESTRATION
     * ========================================================= */
    public function getCatalogPage(array $queryParams): array
    {
        $section = $this->getCategory($queryParams);
        $search = $this->getSearchTerm($queryParams);

        $currentPage = $this->getCurrentPage($queryParams);

        $totalItems = $this->repo->count($section, $search);

        $pagination = $this->buildPagination($totalItems, $currentPage);

        $catalog = $this->loadCatalogData(
            $section,
            $search,
            $pagination['limit'],
            $pagination['offset'],
        );

        return [
            'catalog' => $catalog,
            'section' => $section,
            'search' => $search,
            'currentPage' => $pagination['currentPage'],
            'totalPages' => $pagination['totalPages'],
            'pageTitle' => $this->buildPageTitle($section),
            'queryString' => $this->buildQueryString($section, $search),
        ];
    }

    /* =========================================================
     * CATEGORY VALIDATION
     * ========================================================= */
    private function getCategory(array $params): ?string
    {
        $category = $params['cat'] ?? null;

        $allowed = ['books', 'movies', 'music'];

        return $category !== null && in_array($category, $allowed, true)
            ? $category
            : null;
    }

    /* =========================================================
     * SEARCH HANDLING
     * ========================================================= */
    private function getSearchTerm(array $params): ?string
    {
        return $this->clean($params['s'] ?? null);
    }

    /* =========================================================
     * PAGINATION INPUT
     * ========================================================= */
    private function getCurrentPage(array $params): int
    {
        return $this->page($params['pg'] ?? 1);
    }

    /* =========================================================
     * DATA ORCHESTRATION
     * ========================================================= */
    private function loadCatalogData(
        ?string $section,
        ?string $search,
        int $limit,
        int $offset,
    ): array {
        if ($search !== null && $section !== null) {
            return $this->repo->getSearchCatalog(
                $search,
                $section,
                $limit,
                $offset,
            );
        }

        if ($search !== null) {
            return $this->repo->getSearchCatalog(
                $search,
                null,
                $limit,
                $offset,
            );
        }

        if ($section !== null) {
            return $this->repo->getCategoryCatalog($section, $limit, $offset);
        }

        return $this->repo->getAll($limit, $offset);
    }

    /* =========================================================
     * UI HELPERS
     * ========================================================= */
    private function buildPageTitle(?string $section): string
    {
        return $section ? ucfirst($section) : 'Full Catalog';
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

    /* =========================================================
     * SINGLE ITEM
     * ========================================================= */
    public function getById(int $id): array
    {
        return $this->repo->getById($id);
    }
}
