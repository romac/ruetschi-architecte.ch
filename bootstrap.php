<?php

declare(strict_types=1);

use App\Aspect\SiteKernel;
use App\Content\Catalogue;
use App\Controllers\Pages;
use App\Http\Application;
use App\Http\Router;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

require_once __DIR__ . '/vendor/autoload.php';

$debug = getenv('APP_ENV') === 'dev';
$catalogue = new Catalogue(__DIR__ . '/data/current.db');
$kernel = SiteKernel::getInstance();
$kernel->init([
    'appDir' => __DIR__,
    'cacheDir' => __DIR__ . '/tmp/aop',
    'includePaths' => [__DIR__ . '/src/Controllers'],
    // Git deployments update this checkout in place. Check woven sources for changes.
    'debug' => true,
]);
$kernel->getContainer()->add(Catalogue::class, $catalogue);

return new Application(
    new Router(new Pages($catalogue)),
    new Environment(new FilesystemLoader(__DIR__ . '/src/Views'), ['debug' => $debug]),
    $debug,
);
