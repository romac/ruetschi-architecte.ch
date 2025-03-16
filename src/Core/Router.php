<?php

namespace App\Core;

class Router
{
    private array $routes = [];
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function addRoute(string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'path' => normalizePath($path),
            'controller' => $controller,
            'action' => $action
        ];
    }

    public function dispatch(): void
    {
        $path = getRequestPath();

        foreach ($this->routes as $route) {
            $pattern = preg_replace('/{([^}]+)}/', '(.+)', $route['path']);

            // Check if path matches pattern
            if (preg_match("#^$pattern$#", $path, $matches)) {
                // Remove first match
                array_shift($matches);

                // Execute controller action
                $this->executeController($route['controller'], $route['action'], $matches);
                return;
            }
        }

        $this->notFound();
    }

    private function executeController(string $controllerName, string $action, array $arguments): void
    {
        $controllerClass = "\\App\\Controllers\\$controllerName";

        if (!class_exists($controllerClass)) {
            $this->notFound();
            return;
        }

        $controller = new $controllerClass($this->container);

        if (!method_exists($controller, $action)) {
            $this->notFound();
            return;
        }

        $controller->$action(...$arguments);
    }

    private function notFound(): void
    {
        header("HTTP/1.0 404 Not Found");
        $errorController = new \App\Controllers\ErrorController($this->container);
        $errorController->notFound();
    }
}

function getRequestPath(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = normalizePath($path);
    var_dump($path);
    return $path;
}

function normalizePath(string $path): string
{
    $path = trim($path, '/');
    $path = "/{$path}/";
    $path = preg_replace('#[/]{2,}#', '/', $path);
    return $path;
}
