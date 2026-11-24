# Marc Ruetschi Architecte

The public portfolio is a PHP application backed by the checked-in SQLite database at
`data/current.db`. Serve `public/` as the document root. The locked runtime requires
PHP 8.4.1 or later in the 8.x series, PDO SQLite and the tokenizer extension. The PHP
process needs read access to the database and write access to `tmp/` for the Go! AOP cache.

## Run locally

The repository includes its Composer dependencies for the existing Git-based deployment.
To reproduce them from the lockfile and run the integration tests:

```sh
composer install
composer test
APP_ENV=dev php -S localhost:8080 -t public
```

Open <http://localhost:8080/>. The existing `just serve` command runs the site with FrankenPHP.
`APP_ENV=dev` includes escaped exception details on the error page. Production logs the
exception and returns a generic French message.

## How a page is served

`public/index.php` converts the incoming request to PSR-7 and emits the response.
`bootstrap.php` wires the SQLite catalogue, Go! AOP, the router and Twig.
The router maps the home page, links page, and both portfolio sections to methods on
`App\Controllers\Pages`. The same detail action handles réalisations and concours.
Each project link uses the slug stored in `relations`.

An action marked `#[WithNavigation]` returns a page with its template, content and active
section. Go! AOP weaves `NavigationAspect` around those actions. The advice attaches both
project menus when an action returns a page. A missing record falls through to the French
404 page, which also receives the menus. The 500 page renders independently of SQLite.

Only `src/Controllers/` is woven. Generated PHP lives under `tmp/aop/`. The kernel checks
source freshness so an in-place update of a controller or aspect takes effect on the next request.
