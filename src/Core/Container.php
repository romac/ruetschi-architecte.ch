<?php

namespace App\Core;

class Container
{
    private array $services = [];

    public function set(string $name, $service): void
    {
        $this->services[$name] = $service;
    }

    public function get(string $name)
    {
        if (!$this->has($name)) {
            throw new \Exception("Service '$name' not found in container");
        }

        if ($this->services[$name] instanceof \Closure) {
            $this->services[$name] = ($this->services[$name])($this);
        }

        return $this->services[$name];
    }

    public function __get(string $name)
    {
        return $this->get($name);
    }

    public function has(string $name): bool
    {
        return isset($this->services[$name]);
    }
}
