<?php

namespace App\Controllers;

use \App\Core\{Controller, View};

class ErrorController extends Controller
{
    public function notFound(): View
    {
        http_response_code(404);

        $db = $this->container->get('db');
        $menuModel = new \App\Models\MenuModel($db);

        $pageData = [
            'title' => 'Page non trouvée!',
            'content' => '<h2>Page non trouvée!</h2>' . "\n"
                       . '<p>La page que vous avez demandée ( <em>'
                       . $_SERVER['REQUEST_URI']
                       . '</em> ) n\'existe pas!<br /><br />' . "\n"
                       . '<a href="/">Retour à l\'accueil</a>.</p>' . "\n",
        ];

        $menuData = $menuModel->getMenuData();

        return $this->pageView($pageData, $menuData);
    }

    public function internalError(): View
    {
        http_response_code(500);

        $db = $this->container->get('db');
        $menuModel = new \App\Models\MenuModel($db);

        $pageData = [
            'title' => 'Erreur interne!',
            'content' => '<h2>Erreur interne!</h2>' . "\n"
                       . '<p>Une erreur interne est survenue!<br /><br />' . "\n"
                       . 'Veuillez réessayer plus tard.</p>' . "\n",
        ];

        $menuData = $menuModel->getMenuData();

        return $this->pageView($pageData, $menuData);
    }
}
