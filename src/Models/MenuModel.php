<?php

namespace App\Models;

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
            'a_act' => $this->getActive('accueil'),
            'r_act' => $this->getActive('realisations'),
            'c_act' => $this->getActive('concours'),
            'l_act' => $this->getActiveClass('liens'),
            'realisations' => $this->getRealisationsMenu(),
            'concours' => $this->getConcoursMenu()
        ];
    }

    private function getActive(string $page): string
    {
        return ($this->currentPage === $page) ? 'act ' : '';
    }

    private function getActiveClass(string $page): string
    {
        return ($this->currentPage === $page) ? 'class="act" ' : '';
    }

    private function getRealisationsMenu(): string
    {
        $output = '';
        $result = $this->db->select('REALISATIONS', 'ALL', 'ORDER BY id_realisations DESC');

        while ($row = $this->db->fetchAssoc($result)) {
            $output .= str_repeat("\t", 6) . '<li><a href="/realisations/'
                    . \App\Services\UrlService::encode($row['short_title'])
                    . '/">' . $row['short_title'] . '</a></li>' . "\n";
        }

        return $output;
    }

    private function getConcoursMenu(): string
    {
        $output = '';
        $result = $this->db->select('CONCOURS', 'ALL', 'ORDER BY id_concours DESC LIMIT 0,30');

        while ($row = $this->db->fetchAssoc($result)) {
            $output .= str_repeat("\t", 6) . '<li><a href="/concours/'
                    . \App\Services\UrlService::encode($row['short_title'])
                    . '/">' . $row['short_title'] . '</a></li>' . "\n";
        }

        return $output;
    }
}
