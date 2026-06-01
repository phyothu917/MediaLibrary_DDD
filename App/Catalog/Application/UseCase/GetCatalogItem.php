<?php
namespace App\Catalog\Application\UseCase;

use App\Catalog\Infrastructure\Repository\CatalogRepository;

use App\Shared\Infrastructure\Exceptions\NotFoundException;

class GetCatalogItem
{
    public function __construct(private CatalogRepository $repo) {}

    public function execute(int $id): array
    {
        $item = $this->repo->getById($id);

        if (!$item) {
            throw new NotFoundException('Catalog item not found');
        }

        return $item;
    }
}
?>
