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

        $pageData = $pageModel->getRealisationsList();
        $menuData = $menuModel->getMenuData();

        return $this->pageView('page', $pageData, $menuData);
    }

    public function show(string $id): ?View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'realisations');

        $pageData = $pageModel->getRealisation($id);
        $menuData = $menuModel->getMenuData();

        if ($pageData == null) {
            return null;
        }

        return $this->pageView('project', $pageData, $menuData);
    }
}
