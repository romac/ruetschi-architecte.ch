<?php

namespace App\Core;

abstract class Controller
{
    protected Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    protected function render(string $template, array $data = []): void
    {
        $view = $this->container->get('view');
        echo $view->render($template, $data);
    }

    protected function renderPage(array $pageData, array $menuData): void
    {
        $this->render('template.twig', [
            'page' => $pageData,
            'menu' => $menuData,
            'base_url' => $this->container->get('config')->get('base_url')
        ]);
    }
}
