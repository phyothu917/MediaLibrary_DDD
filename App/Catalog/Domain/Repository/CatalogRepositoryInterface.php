<?php
namespace App\Catalog\Domain\Repository;
use App\Shared\Domain\Repository\BaseRepositoryInterface;
/**
 * Defines methods for retrieving catalog data
 * from the data source.
 */

interface CatalogRepositoryInterface extends BaseRepositoryInterface
{
    // Get catalog items by category
    public function getCategoryCatalog($category, $limit = null, $offset = 0);

    // Search catalog items by keyword and category
    public function getSearchCatalog(
        $search,
        $category = null,
        $limit = null,
        $offset = 0,
    );

    // Get random catalog items
    public function getRandomCatalog();
}
