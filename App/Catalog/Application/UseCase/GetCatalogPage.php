<?php
namespace App\Catalog\Application\UseCase;

use App\Catalog\Domain\Repository\CatalogRepositoryInterface;

class GetCatalogPage
{
    public function __construct(private CatalogRepositoryInterface $repo) {}

    public function execute(array $query): array
    {
        $section = $query['cat'] ?? null;
        $search = $query['s'] ?? null;

        if ($search && $section) {
            return $this->repo->getSearchCatalog($search, $section);
        }

        if ($search) {
            return $this->repo->getSearchCatalog($search);
        }

        if ($section) {
            return $this->repo->getCategoryCatalog($section);
        }

        return $this->repo->getAll();
    }
}
?>
