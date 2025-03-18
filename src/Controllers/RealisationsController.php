<?php

namespace App\Controllers;

use \App\Core\{Controller, View, Method};
use \App\Core\Attributes\{Route, RouteGroup};

#[RouteGroup('/realisations')]
class RealisationsController extends Controller
{
    #[Route(Method::GET, '/')]
    public function index(): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'realisations');

        $pageData = $pageModel->getRealisationsList();
        $menuData = $menuModel->getMenuData();

        return $this->pageView('page', $pageData, $menuData);
    }

    #[Route(Method::GET, '/{id}')]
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
