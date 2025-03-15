<?php

define('APP_ROOT', dirname(__DIR__));

// Load Composer autoloader
require_once APP_ROOT . '/vendor/autoload.php';

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize the application
$app = App\Core\Application::getInstance();
$app->run();
