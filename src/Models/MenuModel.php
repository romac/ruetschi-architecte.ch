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
            'realisations' => $this->getPagesMenu('realisations', 'id_realisations'),
            'concours' => $this->getPagesMenu('concours', 'id_concours')
        ];
    }

    private function getPagesMenu(string $table, string $idColumn): array
    {
        $result = $this->db->select($table, '*', "ORDER BY $idColumn DESC");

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
