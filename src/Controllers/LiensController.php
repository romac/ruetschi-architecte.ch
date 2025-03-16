<?php

namespace App\Controllers;

class LiensController extends \App\Controllers\HomeController
{
    public function index(): void
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'liens');

        $pageData = $pageModel->getPage('liens', '0');
        $menuData = $menuModel->getMenuData();

        $this->renderPage($pageData, $menuData);
    }
}
