<?php
namespace App\Catalog\Application\UseCase;

use App\Catalog\Domain\Repository\CatalogRepositoryInterface;

class GetCatalogPage
{
    public function __construct(private CatalogRepositoryInterface $repo) {}

    public function execute(array $query): array
    {
        // -----------------------
        // INPUTS
        // -----------------------
        $section = $query['cat'] ?? null;
        $search = $query['s'] ?? null;

        $limit = 8;
        $pageNumber = isset($query['pg']) ? max(1, (int) $query['pg']) : 1;

        $offset = ($pageNumber - 1) * $limit;

        // Normalize category (IMPORTANT FIX)
        if ($section) {
            $section = ucfirst(strtolower($section));
        }

        // -----------------------
        // DATA FETCHING
        // -----------------------
        if ($search && $section) {
            $catalog = $this->repo->getSearchCatalog(
                $search,
                $section,
                $limit,
                $offset,
            );
            $totalItems = $this->repo->count([$search, $section]);
        } elseif ($search) {
            $catalog = $this->repo->getSearchCatalog(
                $search,
                null,
                $limit,
                $offset,
            );
            $totalItems = $this->repo->count([$search, null]);
        } elseif ($section) {
            $catalog = $this->repo->getCategoryCatalog(
                $section,
                $limit,
                $offset,
            );
            $totalItems = $this->repo->count([
                $search ?? null,
                $section ?? null,
            ]);
        } else {
            $catalog = $this->repo->getAll($limit, $offset);
            $totalItems = $this->repo->count([null, null]);
        }

        // -----------------------
        // PAGINATION CALCULATION
        // -----------------------
        $totalPages = (int) ceil($totalItems / $limit);

        // -----------------------
        // RETURN (CONSISTENT STRUCTURE)
        // -----------------------
        return [
            'pageTitle' => 'Catalog',
            'catalog' => $catalog,
            'search' => $search,
            'section' => $section,
            'page' => $pageNumber,
            'limit' => $limit,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
        ];
    }
}
?>
