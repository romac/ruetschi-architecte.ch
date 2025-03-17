<?php

namespace App\Core;

enum Method: string {
    case GET = 'GET';
    case POST = 'POST';
    case PUT = 'PUT';
    case DELETE = 'DELETE';
}

final readonly class Route {
    public array $methods;
    public string $path;
    public string $controller;
    public string $action;
    public bool $isFallback;

    private function __construct(?Method $method, string $path, string $controller, string $action) {
        $this->methods = $method != null ? [$method] : [];
        $this->path = normalizePath($path);
        $this->controller = $controller;
        $this->action = $action;
        $this->isFallback = $method === null;
    }

    public function forMethod(Method $method): bool {
        return $this->isFallback || in_array($method, $this->methods);
    }

    public static function get(string $path, string $controller, string $action): self {
        return new self(Method::GET, $path, $controller, $action);
    }

    public static function fallback(?string $path, string $controller, string $action): self {
        return new self(null, (string)$path, $controller, $action);
    }
}

final readonly class CompiledRoute {
    public string $pattern;
    public Route $route;

    public function __construct(Route $route) {
        $pattern = preg_replace('/{([^}]+)}/', '(.+)', $route->path);

        $this->pattern = "#^$pattern$#";
        $this->route = $route;
    }

    public function match(Method $method, string $path, array &$matches): bool {
        if ($this->route->isFallback) {
            return true;
        }

        if (!$this->route->forMethod($method)) {
            return false;
        }

        if (preg_match($this->pattern, $path, $matches) != 0) {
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

    public function getMethod(): Method {
        return $this->route->method;
    }

    public function isFallback(): bool {
        return $this->route->isFallback();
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

    public function addRoute(Route $route): self
    {
        $this->routes[] = $route;
        $this->compiledRoutes[] = new CompiledRoute($route);

        return $this;
    }

    public function get(string $path, string $controller, string $action): self
    {
        $route = Route::get($this->currentPrefix . $path, $controller, $action);
        return $this->addRoute($route);
    }

    public function fallback(string $controller, string $action): self
    {
        $route = Route::fallback($this->currentPrefix, $controller, $action);
        return $this->addRoute($route);
    }

    public function dispatch(): void
    {
        $method = $this->getRequestMethod();
        $path = $this->getRequestPath();

        foreach ($this->compiledRoutes as $route) {
            $captures = array();
            if ($route->match($method, $path, $captures)) {
                $this->executeController($route->getController(), $route->getAction(), $captures);
                return;
            }
        }
    }

    protected function executeController(string $controllerClass, string $action, array $arguments): void
    {
        if (!class_exists($controllerClass)) {
            $this->internalError();
            return;
        }

        $controller = new $controllerClass($this->container);

        if (!method_exists($controller, $action)) {
            $this->internalError();
            return;
        }

        $controller->$action(...$arguments);
    }

    protected function internalError(): void
    {
        $errorController = new \App\Controllers\ErrorController($this->container);
        $errorController->internalError();
    }

    protected function getRequestPath(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = normalizePath($path);
        return $path;
    }

    protected function getRequestMethod(): Method
    {
        return Method::from($_SERVER['REQUEST_METHOD']);
    }
}

function normalizePath(string $path): string
{
    $path = trim($path, '/');
    $path = "/{$path}/";
    $path = preg_replace('#[/]{2,}#', '/', $path);
    return $path;
}
