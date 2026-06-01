<?php
namespace App\Catalog\Presentation\ApiController;
use App\Catalog\Application\UseCase\GetCatalogPage;
use App\Catalog\Application\UseCase\GetHomePage;
// require_once BASE_PATH . '/Model/Service/CatalogService.php';

/*
 * API Controller (JSON only)
 */
class ApiCatalogController
{
    private GetHomePage $getHomePage;
    private GetCatalogPage $getCatalogPage;

    public function __construct(GetHomePage $getHomePage, GetCatalogPage $getCatalogPage)
    {
        $this->getHomePage = $getHomePage;
        $this->getCatalogPage = $getCatalogPage;
    }

    /*
     * GET /api/catalog/home
     */
    public function home(): array
    {
        header('Content-Type: application/json');

        $data = $this->getHomePage->execute();

        echo json_encode([
            'status' => true,
            'data' => $data,
        ]);

        return [];
    }

    /*
     * GET /api/catalog
     */
    public function index(): array
    {
        header('Content-Type: application/json');

        $data = $this->getCatalogPage->execute($_GET);

        echo json_encode([
            'status' => true,
            'data' => $data,
        ]);

        return [];
    }
}
