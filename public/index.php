<?php

declare(strict_types=1);

// If APP_ENV environment variable is set to `dev`, display errors
if (getenv('APP_ENV') === 'dev') {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);

    ini_set("html_errors", "1");
    ini_set("error_prepend_string", "<pre style='color: #333; font-face:JetBrains Mono; font-size:12pt;'>");
    ini_set("error_append_string ", "</pre>");
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(0);
}

define('APP_ROOT', dirname(__DIR__));

// Load Composer autoloader
require_once APP_ROOT . '/vendor/autoload.php';

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize the application
$app = App\Core\Application::getInstance();
$app->run();
