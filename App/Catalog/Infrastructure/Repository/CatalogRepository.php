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
        $item = $row;

        $item['authors'] = [];
        $item['stars'] = [];
        $item['artists'] = [];
        $item['director'] = null;

        if (!empty($row['people'])) {
            foreach (explode('|', $row['people']) as $person) {
                if (!str_contains($person, ':')) {
                    continue;
                }

                [$role, $name] = explode(':', $person, 2);

                $role = strtolower(trim($role));
                $name = trim($name);

                if ($role === 'author') {
                    $item['authors'][] = $name;
                }

                if ($role === 'star') {
                    $item['stars'][] = $name;
                }

                if ($role === 'artist') {
                    $item['artists'][] = $name;
                }

                if ($role === 'direct') {
                    $item['director'] = $name;
                }
            }
        }

        return $item;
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

    public function getById(int $id): ?array
    {
        $stmt = $this->call($this->getByIdProcedure, [$id]);

        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        return $item ? $this->map($item) : null;
    }
}
?>
