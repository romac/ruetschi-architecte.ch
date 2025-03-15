<?php

namespace App\Core;

class Application
{
    private static ?self $instance = null;
    private Container $container;
    private Router $router;
    private Config $config;

    private function __construct()
    {
        $this->config = new Config();
        $this->container = new Container();
        $this->router = new Router($this->container);

        $this->registerServices();
        $this->registerRoutes();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function registerServices(): void
    {
        // Register services in the container
        $this->container->set('config', $this->config);
        $this->container->set('router', $this->router);

        // Database service
        $this->container->set('db', function () {
            return new \App\Models\Database($this->config->get('db_path'));
        });

        // Template engine
        $this->container->set('view', function () {
            $loader = new \Twig\Loader\FilesystemLoader(APP_ROOT . '/src/Views');
            $twig = new \Twig\Environment($loader, [
                'cache' => false,
                'debug' => true,
            ]);

            // Add custom Twig filter for URL encoding
            $twig->addFilter(new \Twig\TwigFilter('url_encode', function ($string) {
                return \App\Services\UrlService::encode($string);
            }));

            return $twig;
        });
    }

    private function registerRoutes(): void
    {
        $this->router->addRoute('/', 'HomeController', 'index');
        $this->router->addRoute('/accueil', 'HomeController', 'index');
        $this->router->addRoute('/realisations', 'RealisationController', 'index');
        $this->router->addRoute('/realisations/{id}', 'RealisationController', 'show');
        $this->router->addRoute('/concours', 'ConcoursController', 'index');
        $this->router->addRoute('/concours/{id}', 'ConcoursController', 'show');
        $this->router->addRoute('/liens', 'LiensController', 'index');
    }

    public function run(): void
    {
        $this->router->dispatch();
    }

    public function getContainer(): Container
    {
        return $this->container;
    }
}
