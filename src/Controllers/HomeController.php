<?php

namespace App\Controllers;

use \App\Core\{Controller, View, Method};
use \App\Core\Attributes\{Route, RouteGroup};

class HomeController extends Controller
{
    #[Route(Method::GET, '/')]
    public function index(): View
    {
        $db = $this->container->get('db');
        $pageModel = new \App\Models\PageModel($db);
        $menuModel = new \App\Models\MenuModel($db, 'accueil');

        $pageData = $pageModel->getHome();
        $menuData = $menuModel->getMenuData();

        return $this->pageView('page', $pageData, $menuData);
    }
}
