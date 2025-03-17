<?php

namespace App\Controllers;

use \App\Core\{Controller, View};

class ConcoursController extends Controller
{
    public function index(): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'concours');

        $pageData = $pageModel->getConcoursList();
        $menuData = $menuModel->getMenuData();

        return $this->pageView($pageData, $menuData);
    }

    public function show(string $id): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'concours');

        $pageData = $pageModel->getConcours($id);
        $menuData = $menuModel->getMenuData();

        return $this->pageView($pageData, $menuData);
    }
}
