<?php

namespace App\Core;

use \Psr\Http\Message\ResponseInterface;
use \Nyholm\Psr7\Factory\Psr17Factory;

abstract class Controller
{
    use ViewTrait;

    protected Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    protected function pageView(string $template, array $pageData, array $menuData): View
    {
        return $this->view("$template.twig", [
            'page' => $pageData,
            'menu' => $menuData,
            'base_url' => $this->container->get('config')->get('base_url')
        ]);
    }
}
