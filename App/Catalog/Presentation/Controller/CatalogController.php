<?php
namespace App\Catalog\Presentation\Controller;

use App\Shared\Presentation\BaseController;
use App\Catalog\Application\UseCase\GetHomePage;
use App\Catalog\Application\UseCase\GetCatalogPage;

class CatalogController extends BaseController
{
    public function __construct(
        private GetHomePage $getHomePage,
        private GetCatalogPage $getCatalogPage,
    ) {}

    public function home(): void
    {
        $data = $this->getHomePage->execute();
        $this->view('home', $data);
    }

    public function index(): void
    {
        $data = $this->getCatalogPage->execute($_GET);

        $this->view('catalog', $data);
    }
}
?>
