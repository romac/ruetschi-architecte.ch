<?php

namespace App\Models;

use \App\Services\UrlService;

class MenuModel
{
    private Database $db;
    private string $currentPage;

    public function __construct(Database $db, string $currentPage = 'accueil')
    {
        $this->db = $db;
        $this->currentPage = $currentPage;
    }

    public function getMenuData(): array
    {
        return [
            'active' => $this->currentPage,
            'realisations' => $this->getPagesMenu('realisations'),
            'concours' => $this->getPagesMenu('concours')
        ];
    }

    private function getPagesMenu(string $table): array
    {
        $result = $this->db->select($table, '*', "ORDER BY id DESC");

        $output = [];

        while ($row = $result->fetch()) {
            $output[] = array(
                'title' => $row['short_title'],
                'url' => '/' . $table . '/' . UrlService::slug($row['short_title']) . '/',
            );
        }

        return $output;
    }
}
