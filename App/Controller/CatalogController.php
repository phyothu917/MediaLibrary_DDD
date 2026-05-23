<?php

namespace App\Controller;
use App\Controller\BaseController;
use App\Service\CatalogService;

/**
 * Thin Controller:
 * Handles request → service → view
 */
class CatalogController extends BaseController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    /**
     * Homepage
     */
    public function home(): void
    {
        $data = $this->catalogService->getHomePageData();

        $this->view('home', $data);
    }

    /**
     * Catalog page
     */
    public function index(): void
    {
        $data = $this->catalogService->getCatalogPage($_GET);

        $this->view('catalog', $data);
    }
}
