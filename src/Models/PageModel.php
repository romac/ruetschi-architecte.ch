<?php

namespace App\Models;

class PageModel
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getHome(): array
    {
        $result = $this->db->select('pages', '*', "WHERE id = :id LIMIT 1", array(':id' => 1));
        $data = $result->fetch();

        return [
            'title' => $data['title'],
            'content' => $data['content'],
        ];
    }

    public function getLinks(): array
    {
        $res = $this->db->select('LIENS', '*');

        $data = [];

        while ($row = $res->fetch()) {
            $data[] = [
                'title' => $row['title'],
                'image_url' => $row['image_url'],
                'links' => json_decode($row['links']),
            ];
        }

        return [
            'title' => 'liens',
            'data' => $data,
        ];
    }

    public function getRealisationsList(): array
    {
        return $this->getProjectsList(2);
    }

    public function getConcoursList(): array
    {
        return $this->getProjectsList(3);
    }

    public function getProjectsList(int $pageId): array
    {
        $result = $this->db->select('pages', '*', "WHERE id = :id LIMIT 1", array(':id' => $pageId));
        $data = $result->fetch();
        return [
            'title' => $data['title'],
            'content' => $data['content'],
        ];
    }

    public function getRealisation(string $id): ?array
    {
        return $this->getProjectPage('realisations', $id);
    }

    public function getConcours(string $id): ?array
    {
        return $this->getProjectPage('concours', $id);
    }

    public function getProjectPage(string $page, string $id): ?array
    {
        $result = $this->db->select(
            'relations',
            'record_id',
            "WHERE url = :id AND page = :page LIMIT 1",
            [':id' => $id, ':page' => $page]
        );

        $idData = $result->fetch();

        if (!$idData) {
            return null;
        }

        $recordId = $idData['record_id'];

        $result = $this->db->select($page, '*', "WHERE id = :id LIMIT 1", [':id' => $recordId]);
        $data = $result->fetch();

        $pageResult = $this->db->select(
            'pages',
            'title',
            "WHERE url = :page LIMIT 1",
            [':page' => $page]
        );

        $pageData = $pageResult->fetch();

        return [
            'title' => $pageData['title'] . ' - ' . $data['short_title'],
            'data' => $data,
        ];
    }
}
