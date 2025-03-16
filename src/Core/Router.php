<?php

namespace App\Core;

final readonly class Route {
    public string $path;
    public string $controller;
    public string $action;

    public function __construct(string $path, string $controller, string $action) {
        $this->path = normalizePath($path);
        $this->controller = $controller;
        $this->action = $action;
    }
}

final readonly class CompiledRoute {
    public string $pattern;
    public Route $route;

    public function __construct(string $pattern, Route $route) {
        $this->pattern = $pattern;
        $this->route = $route;
    }

    public function match(string $path, array &$matches): bool {
        if (preg_match($this->pattern, $path, $matches) != 0) {
            // Remove first match
            array_shift($matches);
            return true;
        }

        return false;
    }

    public function getController(): string {
        return $this->route->controller;
    }

    public function getAction(): string {
        return $this->route->action;
    }
}

class Router
{
    private array $routes = [];
    private array $compiledRoutes = [];
    private ?string $currentPrefix = null;

    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function group(string $prefix, callable $callback): self
    {
        $previousPrefix = $this->currentPrefix;
        $this->currentPrefix = $prefix;

        $callback($this);

        $this->currentPrefix = $previousPrefix;

        return $this;
    }

    public function addRoute(string $path, string $controller, string $action): self
    {
        $route = new Route($this->currentPrefix . $path, $controller, $action);

        $this->routes[] = $route;
        $this->compiledRoutes[] = $this->compileRoute($route);

        return $this;
    }

    private function compileRoute(Route $route): CompiledRoute
    {
        $pattern = preg_replace('/{([^}]+)}/', '(.+)', $route->path);
        return new CompiledRoute("#^$pattern$#", $route);
    }

    public function dispatch(): void
    {
        $path = getRequestPath();

        foreach ($this->compiledRoutes as $route) {
            $captures = array();
            if ($route->match($path, $captures)) {
                $this->executeController($route->getController(), $route->getAction(), $captures);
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
        http_response_code(404);

        $errorController = new \App\Controllers\ErrorController($this->container);
        $errorController->notFound();
    }
}

function getRequestPath(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = normalizePath($path);
    return $path;
}

function normalizePath(string $path): string
{
    $path = trim($path, '/');
    $path = "/{$path}/";
    $path = preg_replace('#[/]{2,}#', '/', $path);
    return $path;
}
