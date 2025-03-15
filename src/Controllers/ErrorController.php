<?php

namespace App\Controllers;

use App\Core\Controller;

class ErrorController extends Controller
{
    public function notFound(): void
    {
        $db = $this->container->get('db');
        $menuModel = new \App\Models\MenuModel($db);

        $pageData = [
            'title' => 'Page non trouvée!',
            'content' => '<h2>Page non trouvée!</h2>' . "\n"
                       . '<p>La page que vous avez demandée ( <em>'
                       . $_SERVER['REQUEST_URI']
                       . '</em> ) n\'existe pas!<br /><br />' . "\n"
                       . '<a href="/">Retour à l\'accueil</a>.</p>' . "\n",
            'fbMetas' => [
                'og:site_name' => 'marc ruetschi architecte epfl - sia',
                'og:type' => 'website',
                'og:country-name' => 'Switzerland'
            ],
            'insertFbLike' => false
        ];

        $menuData = $menuModel->getMenuData();

        $this->render('template.twig', [
            'page' => $pageData,
            'menu' => $menuData,
            'c' => $this->container->get('config')->get('config')
        ]);
    }
}
