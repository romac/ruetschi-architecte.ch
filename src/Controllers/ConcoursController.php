<?php

namespace App\Controllers;

class ConcoursController extends \App\Controllers\HomeController
{
    public function index(): void
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'concours');

        $pageData = $pageModel->getPage('concours', '0');
        $menuData = $menuModel->getMenuData();

        $this->renderPage($pageData, $menuData);
    }

    public function show(string $id): void
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'concours');

        $pageData = $pageModel->getPage('concours', $id);
        $menuData = $menuModel->getMenuData();

        $this->renderPage($pageData, $menuData);
    }
}
