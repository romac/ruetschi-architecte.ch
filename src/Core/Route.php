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

