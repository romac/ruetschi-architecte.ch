<?php

namespace App\Controllers;

use \App\Core\{Controller, View, Method};
use \App\Core\Attributes\{Route, RouteGroup};

#[RouteGroup('/liens')]
class LinksController extends Controller
{
    #[Route(Method::GET, '/')]
    public function index(): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'liens');

        $pageData = $pageModel->getLinks();
        $menuData = $menuModel->getMenuData();

        return $this->pageView('links', $pageData, $menuData);
    }
}
