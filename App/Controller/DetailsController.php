<?php

namespace App\Controller;

use App\Service\CatalogService;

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
            $this->redirect('index.php?page=catalog');
        }

        $data = $this->catalogService->getCatalogItem($id);

        $item = $data['item'];
        $authors = $data['relations'];

        if (empty($item)) {
            $this->redirect('index.php?page=catalog');
        }

        $pageTitle = $item['title'];
        $section = $item['category'];

        require BASE_PATH . '/view/details.php';
    }
}
