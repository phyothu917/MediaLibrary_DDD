<?php
namespace App\Repository;
use App\Repository\BaseRepository;
use App\Contract\CatalogRepositoryInterface;
use inc\Database;
use PDO;
/**
 * Handles catalog database operations using PDO
 * and communicates with stored procedures.
 */

class CatalogRepository extends BaseRepository implements CatalogRepositoryInterface
{
    //private PDO $db; // data type

    public function __construct(PDO $db)
    {
        // Store database connection
        parent::__construct($db);
    }

    // Get catalog items by category
    function getCategoryCatalog($category, $limit = null, $offset = 0)
    {
        $result = $this->db->prepare(' CALL sp_get_catalog ( ? , ? , ? )');

        $result->bindParam(1, $category, PDO::PARAM_STR);

        $result->bindParam(
            2,
            $limit,
            $limit === null ? PDO::PARAM_NULL : PDO::PARAM_INT,
        );

        $result->bindParam(3, $offset, PDO::PARAM_INT);

        $result->execute();

        $catalog = $result->fetchAll();

        $result->closeCursor();

        return $catalog;
    }

    // Search catalog items by keyword and category
    function getSearchCatalog(
        $search,
        $category = null,
        $limit = null,
        $offset = 0,
    ) {
        $search = $search === '' ? null : $search;
        $category = $category === '' ? null : $category;

        $result = $this->db->prepare(
            ' CALL sp_search_catalog (? , ? , ? , ? )',
        );

        $result->bindValue(
            1,
            $search,
            $search === null ? PDO::PARAM_NULL : PDO::PARAM_STR,
        );

        $result->bindValue(
            2,
            $category,
            $category === null ? PDO::PARAM_NULL : PDO::PARAM_STR,
        );

        $result->bindValue(3, $limit, PDO::PARAM_INT);
        $result->bindValue(4, $offset, PDO::PARAM_INT);

        $result->execute();

        $catalog = $result->fetchAll();

        $result->nextRowset();
        $result->closeCursor();

        return $catalog;
    }

    // Get random catalog items
    function getRandomCatalog()
    {
        $result = $this->db->query(' SELECT * FROM view_random '); // temp table

        $catalog = $result->fetchAll();

        return $catalog;
    }
}
