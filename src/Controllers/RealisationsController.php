<?php

namespace App\Controllers;

use \App\Core\{Controller, View};

class RealisationsController extends Controller
{
    public function index(): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'realisations');

        $pageData = $pageModel->getPage('realisations', '0');
        $menuData = $menuModel->getMenuData();

        return $this->pageview($pageData, $menuData);
    }

    public function show(string $id): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'realisations');

        $pageData = $pageModel->getPage('realisations', $id);
        $menuData = $menuModel->getMenuData();

        return $this->pageView($pageData, $menuData);
    }
}
