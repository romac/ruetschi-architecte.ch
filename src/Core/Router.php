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

    public function registerClass(string $controller): self
    {
        if (!class_exists($controller)) {
            throw new \Exception("Controller class not found: {$controller}");
        }

        $class = new \ReflectionClass($controller);

        $routeGroupAttributes = $class->getAttributes(\App\Core\Attributes\RouteGroup::class);
        if (empty($routeGroupAttributes)) {
            return $this->registerRoutes($class);
        }

        foreach ($routeGroupAttributes as $routeGroupAttribute) {
            $routeGroup = $routeGroupAttribute->newInstance();
            $this->group($routeGroup->prefix, function ($router) use ($class) {
                $router->registerRoutes($class);
            });
        }

        return $this;
    }

    private function registerRoutes(\ReflectionClass $class): self
    {
        foreach ($class->getMethods() as $method) {
            $routeAttributes = $method->getAttributes(\App\Core\Attributes\Route::class);
            foreach ($routeAttributes as $routeAttribute) {
                $route = $routeAttribute->newInstance();
                $this->addRoute(new Route(
                    $route->method,
                    $this->currentPrefix . $route->path,
                    $class->getName(),
                    $method->getName()
                ));
            }

            $fallbackAttributes = $method->getAttributes(\App\Core\Attributes\Fallback::class);
            if (count($fallbackAttributes) > 0) {
                $fallback = $fallbackAttributes[0]->newInstance();
                $this->fallback($class->getName(), $method->getName());
            }
        }

        return $this;
    }

    public function group(string $prefix, callable $callback): self
    {
        $previousPrefix = $this->currentPrefix;
        $this->currentPrefix = $prefix;

        $callback($this);

        $this->currentPrefix = $previousPrefix;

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

        throw new \Exception("No route found for request: {$method->value} $path");
    }

    public function dispatchError(\Throwable $error): View
    {
        $errorController = new \App\Controllers\ErrorController($this->container);
        return $errorController->internalError($error);
    }

    protected function addRoute(Route $route): self
    {
        $this->routes[] = $route;
        $this->compiledRoutes[] = new CompiledRoute($route);

        return $this;
    }

    protected function executeController(string $controllerClass, string $action, array $arguments): ?View
    {
        if (!class_exists($controllerClass)) {
            throw new \Exception("Controller class not found: $controllerClass");
        }

        $controller = new $controllerClass($this->container);

        if (!method_exists($controller, $action)) {
            throw new \Exception("Action not found in controller $controllerClass: $action");
        }

        return $controller->$action(...$arguments);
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
