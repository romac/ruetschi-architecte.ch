<?php

namespace App\Core;

use \App\Controllers\HomeController;
use \App\Controllers\RealisationController;
use \App\Controllers\ConcoursController;
use \App\Controllers\LinksController;
use \App\Core\Discovery\ControllerDiscovery;

class Application
{
    private static ?self $instance = null;

    private Container $container;
    private Router $router;
    private Config $config;
    private ControllerDiscovery $controllerDiscovery;

    private function __construct()
    {
        $this->config = new Config();
        $this->container = new Container();
        $this->router = new Router($this->container);

        $this->controllerDiscovery = new ControllerDiscovery(
            $this->config->root . '/src/Controllers',
            $this->config->tmp_path . '/controllers.cache.php'
        );

        $this->registerServices();
        $this->performDiscovery();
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
            $twig->addFilter(new \Twig\TwigFilter('slug', function($string) {
                return \App\Services\UrlService::slug($string);
            }));

            return $twig;
        });
    }

    private function registerRoutes(): void
    {
        $controllers = $this->controllerDiscovery->discover();

        foreach ($controllers as $controller) {
            $this->router->registerClass($controller);
        }

        $this->router->fallback(\App\Controllers\ErrorController::class, 'notFound');
    }

    private function performDiscovery(): void
    {
        if ($this->config->env === 'dev') {
            $this->controllerDiscovery->rebuildCache();
        }

        $this->controllerDiscovery->discover();
    }

    private function handleException(\Throwable $e): void
    {
        $view = $this->router->dispatchError($e);
        $content = $view->render($this->container->get('view'));

        echo $content;
    }

    public function run(): void
    {
        set_exception_handler(fn($e) => $this->handleException($e));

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
