<?php
namespace App\Catalog\Presentation\ApiController;
use App\Catalog\Application\UseCase\GetCatalogItem;
/*
 * API Controller for single catalog item
 * Returns JSON only (no views, no redirects)
 */

class ApiDetailsController
{
    private GetCatalogItem $getCatalogItem;

    public function __construct(GetCatalogItem $getCatalogItem)
    {
        $this->getCatalogItem = $getCatalogItem;
    }

    /*
     * GET /api/catalog/item?id=1
     */
    public function show(): void
    {
        header('Content-Type: application/json');

        // Validate ID
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            echo json_encode([
                "status" => false,
                "message" => "Invalid ID"
            ]);
            exit;
        }

        // Get data from service
        $item = $this->getCatalogItem->execute($id);

        if (empty($item)) {
            echo json_encode([
                "status" => false,
                "message" => "Item not found"
            ]);
            exit;
        }

        // Get extra page-like info (optional for API)
        $response = [
            "status" => true,
            "data" => $item,
            "meta" => [
                "pageTitle" => $item['title'],
                "section" => $item['category']
            ]
        ];

        echo json_encode($response);
        exit;
    }
}