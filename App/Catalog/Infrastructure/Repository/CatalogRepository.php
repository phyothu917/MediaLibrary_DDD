<?php
namespace App\Catalog\Infrastructure\Repository;
use App\Shared\Infrastructure\BaseRepository;
use App\Catalog\Domain\Repository\CatalogRepositoryInterface;
use PDO;
/**
 * Handles catalog database operations using PDO
 * and communicates with stored procedures.
 */

class CatalogRepository extends BaseRepository implements
    CatalogRepositoryInterface
{
    protected string $getByIdProcedure = 'sp_get_item_full_detail';

    protected string $getAllProcedure = 'sp_get_full_catalog';

    protected string $countProcedure = 'sp_search_catalog_count';

    protected string $createProcedure = 'sp_create_catalog';
    protected string $updateProcedure = 'sp_update_catalog';
    protected string $deleteProcedure = 'sp_delete_catalog';

    public function __construct(PDO $db)
    {
        parent::__construct($db);
    }

    protected function map(array $row): mixed
    {
        return $row;
    }

    public function getCategoryCatalog(
        $category,
        $limit = null,
        $offset = 0,
    ): array {
        $stmt = $this->call('sp_get_catalog', [$category, $limit, $offset]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map([$this, 'map'], $rows);
    }

    public function getSearchCatalog(
        $search,
        $category = null,
        $limit = null,
        $offset = 0,
    ): array {
        $stmt = $this->call('sp_search_catalog', [
            $search,
            $category,
            $limit,
            $offset,
        ]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map([$this, 'map'], $rows);
    }

    public function getRandomCatalog(): array
    {
        $rows = $this->query('SELECT * FROM view_random')->fetchAll(
            PDO::FETCH_ASSOC,
        );

        return array_map([$this, 'map'], $rows);
    }

    
}
?>
