<?php

namespace App\Controllers;

use App\Core\{Controller, View};

class HomeController extends Controller
{
    public function index(): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'accueil');

        $pageData = $pageModel->getPage('accueil', '0');
        $menuData = $menuModel->getMenuData();

        return $this->pageView($pageData, $menuData);
    }
}
