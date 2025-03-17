<?php

namespace App\Core;

use \Psr\Http\Message\{RequestInterface, ServerRequestInterface, ResponseInterface};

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

    public function dispatch(ServerRequestInterface $request): View
    {
        $method = $this->getRequestMethod($request);
        $path = $this->getRequestPath($request);

        foreach ($this->compiledRoutes as $route) {
            $captures = array();
            if ($route->match($method, $path, $captures)) {
                $view = $this->executeController($route->getController(), $route->getAction(), $captures);

                if ($view instanceof View) {
                    return $view;
                }
            }
        }

        return $this->internalError();
    }

    protected function executeController(string $controllerClass, string $action, array $arguments): ?View
    {
        if (!class_exists($controllerClass)) {
            return $this->internalError();
        }

        $controller = new $controllerClass($this->container);

        if (!method_exists($controller, $action)) {
            return $this->internalError();
        }

        return $controller->$action(...$arguments);
    }

    protected function internalError(): View
    {
        $errorController = new \App\Controllers\ErrorController($this->container);
        return $errorController->internalError();
    }

    protected function getRequestPath(ServerRequestInterface $request): string
    {
        $params = $request->getServerParams();
        $path = parse_url($params['REQUEST_URI'], PHP_URL_PATH);
        $path = normalizePath($path);
        return $path;
    }

    protected function getRequestMethod(RequestInterface $request): Method
    {
        return Method::from($request->getMethod());
    }
}

function normalizePath(string $path): string
{
    $path = trim($path, '/');
    $path = "/{$path}/";
    $path = preg_replace('#[/]{2,}#', '/', $path);
    return $path;
}
