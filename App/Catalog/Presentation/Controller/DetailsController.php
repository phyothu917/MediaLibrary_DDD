<?php

namespace App\Catalog\Presentation\Controller;

use App\Shared\Presentation\BaseController;
use App\Catalog\Application\UseCase\GetCatalogItem;
use App\Shared\Infrastructure\Exceptions\NotFoundException;

class DetailsController extends BaseController
{
    public function __construct(private GetCatalogItem $getCatalogItem) {}

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            throw new NotFoundException('Invalid catalog ID');
        }

        $item = $this->getCatalogItem->execute($id);

        require BASE_PATH . '/view/details.php';
    }
}
