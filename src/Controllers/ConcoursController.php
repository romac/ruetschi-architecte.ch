<?php

namespace App\Controllers;

use \App\Core\{Controller, View, Method};
use \App\Core\Attributes\{Route, RouteGroup};

#[RouteGroup('/concours')]
class ConcoursController extends Controller
{
    #[Route(Method::GET, '/')]
    public function index(): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'concours');

        $pageData = $pageModel->getConcoursList();
        $menuData = $menuModel->getMenuData();

        return $this->pageView('page', $pageData, $menuData);
    }

    #[Route(Method::GET, '/{id}')]
    public function show(string $id): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'concours');

        $pageData = $pageModel->getConcours($id);
        $menuData = $menuModel->getMenuData();

        return $this->pageView('project', $pageData, $menuData);
    }
}
