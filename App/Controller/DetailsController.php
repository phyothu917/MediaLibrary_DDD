<?php

namespace App\Controller;

use App\Service\CatalogService;
use App\Exceptions\NotFoundException;
/**
 * Handles displaying detailed information
 * for a single catalog item.
 */
class DetailsController extends BaseController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            throw new NotFoundException('Invalid catalog ID');
        }

        $data = $this->catalogService->getCatalogItem($id);

        $item = $data;

        require BASE_PATH . '/view/details.php';
    }
}
