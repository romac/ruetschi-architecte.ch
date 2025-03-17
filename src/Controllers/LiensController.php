<?php

namespace App\Controllers;

use \App\Core\{Controller, View};

class LiensController extends Controller
{
    public function index(): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'liens');

        $pageData = $pageModel->getPage('liens', '0');
        $menuData = $menuModel->getMenuData();

        return $this->pageView($pageData, $menuData);
    }
}
