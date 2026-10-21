# Ruetschi Architecte Website

This is the modernized codebase for the Ruetschi Architecte website. The codebase has been
updated to use modern PHP features and SQLite instead of the deprecated MySQL functions.

## Modernization Changes

1. Replaced deprecated MySQL functions with PDO and SQLite
2. Added type declarations and return types for better code quality
3. Updated HTML to be more semantic and accessible
4. Improved security with prepared statements instead of string concatenation
5. Added better error handling and user feedback
6. Updated code style to follow modern PHP conventions

## Running with FrankenPHP

Run `just serve` in production mode (the default), or `just serve dev` for development. Docker Compose serves the repository's `public/` directory using `dunglas/frankenphp:1-php8.5-trixie` (PHP 8.5 on Debian Trixie). Each start pulls the current image to pick up PHP and FrankenPHP patch releases.

The repository is mounted at `/app`, including the SQLite database at `data/current.db` and the writable controller cache in `tmp/`. PHP does not need to be installed on the host.

Use `just up` (or `just up dev` for development) to start in the background, `just down` to stop and remove the container, `just restart` to restart it, `just logs` to follow logs, and `just status` to see its status. Run PHP commands with the same runtime using, for example, `just php -v`.

You can also use Compose directly: `docker compose up -d` (production), `APP_ENV=dev docker compose up -d` (development), and `docker compose down`.

As interim precautions for [FrankenPHP issue #2732](https://github.com/php/frankenphp/issues/2732), Compose disables PHP session upload progress and rejects multipart form requests in Caddy before they reach PHP. This site has no upload endpoints. These precautions are not a confirmed fix; install the patched image when available with `docker compose pull && docker compose up -d --force-recreate`, then check `docker compose exec papa php -v`.

## Migration from MySQL to SQLite

### Prerequisites

- PHP 8.5 (provided by the FrankenPHP Docker image)
- SQLite3 extension enabled
- PDO SQLite extension enabled

### Steps to Migrate

1. Make sure the SQLite PHP extension is enabled in your php.ini:
   ```
   extension=pdo_sqlite
   extension=sqlite3
   ```

2. Create the data directory:
   ```bash
   mkdir -p data
   chmod 755 data
   ```

3. Run the migration script to transfer data from MySQL to SQLite:
   ```
   php admin/migrate-to-sqlite.php
   ```

4. Verify the SQLite database was created in the `data/` directory.

5. If you need to initialize a new empty SQLite database (without migrating data):
   ```bash
   cd data
   sqlite3 ruetschi-architecte.db < init-sqlite.sql
   ```

### Database Structure

The SQLite database has the following tables:

- `CONCOURS`: Architecture competitions
- `LIENS`: Links to external websites
- `PAGES`: Content pages for the website
- `REALISATIONS`: Completed architectural projects
- `RELATIONS`: Routing relationships between URLs and content

## Admin Panel

The admin panel is located at `/admin/` and provides the following features:

- List, add, edit and delete projects
- List, add, edit and delete competitions
- Manage content pages
- Manage external links
