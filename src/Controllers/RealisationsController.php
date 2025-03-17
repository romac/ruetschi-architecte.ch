<?php

namespace App\Controllers;

class RealisationsController extends \App\Core\Controller
{
    public function index(): void
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'realisations');

        $pageData = $pageModel->getPage('realisations', '0');
        $menuData = $menuModel->getMenuData();

        $this->renderPage($pageData, $menuData);
    }

    public function show(string $id): void
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'realisations');

        $pageData = $pageModel->getPage('realisations', $id);
        $menuData = $menuModel->getMenuData();

        $this->renderPage($pageData, $menuData);
    }
}
