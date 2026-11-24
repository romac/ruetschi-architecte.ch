<?php

declare(strict_types=1);

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;

ini_set('display_errors', getenv('APP_ENV') === 'dev' ? '1' : '0');

try {
    $application = require dirname(__DIR__) . '/bootstrap.php';
    $factory = new Psr17Factory();
    $request = (new ServerRequestCreator($factory, $factory, $factory, $factory))->fromGlobals();
    $response = $application->handle($request);

    http_response_code($response->getStatusCode());
    foreach ($response->getHeaders() as $name => $values) {
        foreach ($values as $value) {
            header($name . ': ' . $value, false);
        }
    }
    echo $response->getBody();
} catch (Throwable $error) {
    // Bootstrap and the error template can also fail.
    error_log((string) $error);
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
        echo 'Une erreur interne est survenue.';
    }
}
