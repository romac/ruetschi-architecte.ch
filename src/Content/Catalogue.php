<?php

declare(strict_types=1);

namespace App\Content;

use PDO;
use Pdo\Sqlite;

final class Catalogue
{
    private ?Sqlite $connection = null;

    public function __construct(private readonly string $databasePath) {}

    private function database(): Sqlite
    {
        return $this->connection ??= new Sqlite('sqlite:' . $this->databasePath, options: [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            Sqlite::ATTR_OPEN_FLAGS => Sqlite::OPEN_READONLY,
        ]);
    }

    public function page(string $slug): ?array
    {
        $query = $this->database()->prepare('SELECT title, content FROM pages WHERE url = ? LIMIT 1');
        $query->execute([$slug]);

        return $query->fetch() ?: null;
    }

    public function links(): array
    {
        $rows = $this->database()->query('SELECT title, image_url, links FROM liens ORDER BY id')->fetchAll();
        foreach ($rows as $index => $row) {
            $rows[$index]['links'] = json_decode($row['links'], flags: JSON_THROW_ON_ERROR);
        }

        return $rows;
    }

    public function project(Portfolio $portfolio, string $slug): ?array
    {
        $query = $this->database()->prepare("
            SELECT p.short_title, p.long_title, p.description, p.image_url, pages.title AS section_title
            FROM {$portfolio->value} AS p
            JOIN relations AS r ON r.record_id = p.id
            JOIN pages ON pages.url = r.page
            WHERE r.page = ? AND r.url = ?
            ORDER BY r.id
            LIMIT 1
        ");
        $query->execute([$portfolio->value, $slug]);
        $row = $query->fetch();

        return $row ? ['title' => $row['section_title'] . ' - ' . $row['short_title'], 'data' => $row] : null;
    }

    public function navigation(): array
    {
        $menu = [];
        foreach (Portfolio::cases() as $portfolio) {
            $section = $portfolio->value;
            $query = $this->database()->prepare("
                SELECT p.short_title AS title, '/' || r.page || '/' || r.url || '/' AS url
                FROM {$section} AS p
                JOIN relations AS r ON r.id = (
                    SELECT MIN(id) FROM relations WHERE page = ? AND record_id = p.id
                )
                ORDER BY p.id DESC
            ");
            $query->execute([$section]);
            $menu[$section] = $query->fetchAll();
        }

        return $menu;
    }
}
