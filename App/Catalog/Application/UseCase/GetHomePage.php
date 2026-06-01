<?php
namespace App\Catalog\Application\UseCase;

use App\Catalog\Domain\Repository\CatalogRepositoryInterface;

class GetHomePage
{
    public function __construct(private CatalogRepositoryInterface $repo) {}

    public function execute(): array
    {
        return [
            'random' => $this->repo->getRandomCatalog(),
            'pageTitle' => 'Media Library',
            'section' => 'home',
        ];
    }
}
?>
