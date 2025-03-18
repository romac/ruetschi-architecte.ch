<?php

namespace App\Core;

class Config
{
    private array $config;

    public function __construct()
    {
        $this->config = require APP_ROOT . '/config/config.php';
    }

    public function get(string $key, $default = null)
    {
        return $this->config[$key] ?? $default;
    }

    public function __get(string $key)
    {
        return $this->get($key);
    }
}
