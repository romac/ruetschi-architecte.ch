<?php

namespace App\Core;

use \App\Controllers\HomeController;
use \App\Controllers\RealisationController;
use \App\Controllers\ConcoursController;
use \App\Controllers\LiensController;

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

        // Register PSR-17 factory
        $this->container->set('psr17.factory', function() {
            return new \Nyholm\Psr7\Factory\Psr17Factory();
        });

        $this->container->set('server.request.creator', function($container) {
            $factory = $container->get('psr17.factory');
            return new \Nyholm\Psr7Server\ServerRequestCreator(
                $factory, // ServerRequestFactory
                $factory, // UriFactory
                $factory, // UploadedFileFactory
                $factory  // StreamFactory
            );
        });

        // Database service
        $this->container->set('db', function() {
            return new \App\Models\Database($this->config->get('db_path'));
        });

        // Template engine
        $this->container->set('view', function() {
            $loader = new \Twig\Loader\FilesystemLoader(APP_ROOT . '/src/Views');
            $twig = new \Twig\Environment($loader, [
                'cache' => false,
                'debug' => true,
            ]);

            // Add custom Twig filter for URL encoding
            $twig->addFilter(new \Twig\TwigFilter('url_encode', function($string) {
                return \App\Services\UrlService::encode($string);
            }));

            return $twig;
        });
    }

    private function registerRoutes(): void
    {
        $this->router
            ->get('/', \App\Controllers\HomeController::class, 'index')
            ->group('/realisations', function(Router $router) {
                $router->get('/', \App\Controllers\RealisationsController::class, 'index');
                $router->get('/{id}', \App\Controllers\RealisationsController::class, 'show');
            })
            ->group('/concours', function(Router $router) {
                $router->get('/', \App\Controllers\ConcoursController::class, 'index');
                $router->get('/{id}', \App\Controllers\ConcoursController::class, 'show');
            })
            ->get('/liens', \App\Controllers\LiensController::class, 'index')
            ->fallback(\App\Controllers\ErrorController::class, 'notFound');
    }

    public function run(): void
    {
        $creator = $this->container->get('server.request.creator');
        $request = $creator->fromGlobals();

        $view = $this->router->dispatch($request);
        $content = $view->render($this->container->get('view'));

        echo $content;
    }

    public function getContainer(): Container
    {
        return $this->container;
    }
}
