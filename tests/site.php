<?php

declare(strict_types=1);

use App\Content\Catalogue;
use App\Content\Portfolio;
use App\Controllers\Pages;
use App\Http\Application;
use App\Http\Router;
use Nyholm\Psr7\ServerRequest;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$root = dirname(__DIR__);
$app = require $root . '/bootstrap.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function page(Application $app, string $path, int $status = 200, string $method = 'GET'): string
{
    $response = $app->handle(new ServerRequest($method, 'https://portfolio.test' . $path));
    check($response->getStatusCode() === $status, "$method $path expected HTTP $status");
    check($response->getHeaderLine('Content-Type') === 'text/html; charset=UTF-8', "Content type for $path");

    return (string) $response->getBody();
}

$home = page($app, '/');
check(str_contains($home, '<base href="//portfolio.test"'), 'Request-specific base URL');
check(str_contains($home, '<li class="active first">'), 'Accueil is active');
check(str_contains($home, '<title>marc ruetschi architecte epfl - sia</title>'), 'Home title');

$db = new Pdo\Sqlite('sqlite:' . $root . '/data/current.db', options: [
    Pdo\Sqlite::ATTR_OPEN_FLAGS => Pdo\Sqlite::OPEN_READONLY,
]);
$projects = 0;
$firstProjectPath = null;
foreach (['realisations' => 'réalisations', 'concours' => 'concours'] as $section => $label) {
    $overview = page($app, "/$section");
    check($overview === page($app, "/$section//?preview=1"), "Route normalization for $section");
    check((bool) preg_match('~<li class="active">\s*<span>' . $label . '</span>~', $overview), "Active $section");
    $rows = $db->query("SELECT r.url, p.id, p.long_title FROM relations r
        JOIN $section p ON r.record_id = p.id WHERE r.page = '$section' ORDER BY p.id DESC, r.id");
    $lastPosition = -1;
    $previousProject = null;
    foreach ($rows as $row) {
        $path = "/$section/{$row['url']}/";
        $firstProjectPath ??= $path;
        if ($row['id'] !== $previousProject) {
            $position = strpos($home, 'href="' . $path . '"');
            check($position !== false && $position > $lastPosition, "Woven navigation order for $path");
            $lastPosition = $position;
            $previousProject = $row['id'];
        }
        $title = htmlspecialchars($row['long_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        check(str_contains(page($app, $path), "<h2>$title</h2>"), "Project content for $path");
        ++$projects;
    }
    check($lastPosition >= 0, "Expected fixture projects in $section");
}
check(str_contains(page($app, '/liens/'), 'class="link_link_item"'), 'Link groups render');
check(page($app, '/', 200, 'HEAD') === '', 'HEAD omits the body');

foreach (['/unknown', '/concours/unknown', '/realisations/unknown', '/concours/one/two'] as $path) {
    $body = page($app, $path, 404);
    check(str_contains($body, 'Page non trouvée!'), "French 404 for $path");
    check(str_contains($body, 'href="' . $firstProjectPath . '"'), "404 navigation for $path");
}
page($app, '/liens', 404, 'POST');
$target = '/unknown?one=1&two=2';
check(str_contains(page($app, $target, 404), 'one=1&amp;two=2'), 'Escape the 404 request target');

// A historical alias must resolve without adding a second menu entry for the project.
$fixture = tempnam(sys_get_temp_dir(), 'portfolio-alias-');
try {
    check(copy($root . '/data/current.db', $fixture), 'Copy the catalogue fixture');
    $writer = new Pdo\Sqlite('sqlite:' . $fixture);
    $relation = $writer->query("SELECT record_id, url FROM relations WHERE page = 'concours' ORDER BY id LIMIT 1")
        ->fetch(PDO::FETCH_ASSOC);
    $catalogue = new Catalogue($fixture);
    $navigation = $catalogue->navigation();
    $alias = 'historical-' . bin2hex(random_bytes(6));
    $writer->prepare("INSERT INTO relations (page, record_id, url) VALUES ('concours', ?, ?)")
        ->execute([$relation['record_id'], $alias]);

    $original = $catalogue->project(Portfolio::Concours, $relation['url']);
    check($original !== null && $original === $catalogue->project(Portfolio::Concours, $alias), 'Historical URL');
    check($catalogue->navigation() === $navigation, 'Keep one canonical menu link per project');
} finally {
    unlink($fixture);
}

$missing = sys_get_temp_dir() . '/missing-portfolio-' . bin2hex(random_bytes(12)) . '.db';
$router = new Router(new Pages(new Catalogue($missing)));
$twig = new Environment(new FilesystemLoader($root . '/src/Views'));
$log = tempnam(sys_get_temp_dir(), 'portfolio-error-');
$previousLog = ini_set('error_log', $log);
try {
    $production = page(new Application($router, $twig, false), '/', 500);
    check(str_contains($production, 'Erreur interne!'), '500 renders without SQLite');
    check(!str_contains($production, 'PDOException'), 'Production error hides exception details');
    check(str_contains(page(new Application($router, $twig, true), '/', 500), 'PDOException'), 'Dev error details');
    check(str_contains(file_get_contents($log), 'PDOException'), 'Database failures are logged');
    check(!file_exists($missing), 'Reading a missing database must not create it');
} finally {
    ini_set('error_log', $previousLog);
    unlink($log);
}

echo "Passed page, navigation, and error checks including $projects project URLs.\n";
