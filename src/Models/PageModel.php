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
        $result = $this->db->select('PAGES', '*', "WHERE id_page = :id LIMIT 1", array(':id' => 1));
        $data = $result->fetch();

        return [
            'title' => $data['title'],
            'content' => $data['content'],
        ];
    }

    public function getLinks(): array
    {
        $res = $this->db->select('LIENS', '*');

        $content = '';

        while ($row = $res->fetch()) {
            $content .= $this->formatLinkItem($row);
        }

        return [
            'title' => 'liens',
            'content' => $content,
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
        $result = $this->db->select('PAGES', '*', "WHERE id_page = :id LIMIT 1", array(':id' => $pageId));
        $data = $result->fetch();
        return [
            'title' => $data['title'],
            'content' => $data['content'],
        ];
    }

    public function getRealisation(string $id): ?array
    {
        return $this->getProjectPage('REALISATIONS', $id, 2);
    }

    public function getConcours(string $id): ?array
    {
        return $this->getProjectPage('CONCOURS', $id, 3);
    }

    public function getProjectPage(string $table, string $id, int $pageId): ?array
    {
        $result = $this->db->select(
            'RELATIONS',
            'id_record',
            "WHERE url = :id AND page = :page LIMIT 1",
            array(':id' => $id, ':page' => strtolower($table))
        );

        $idData = $result->fetch();

        if (!$idData) {
            return null;
        }

        $idColumn = 'id_' . strtolower($table);
        $recordId = $idData['id_record'];
        $result = $this->db->select(
            $table,
            '*',
            "WHERE $idColumn = :id LIMIT 1",
            array(':id' => $recordId)
        );

        $data = $result->fetch();
        $pageName = strtolower($table);
        $pageResult = $this->db->select(
            'PAGES',
            'title',
            "WHERE url = :page LIMIT 1",
            array(':page' => $pageName)
        );

        $pageData = $pageResult->fetch();

        return [
            'title' => $pageData['title'] . ' - ' . $data['short_title'],
            'data' => $data,
            'content' => $this->formatProjectItem($data),
        ];
    }

    private function formatLinkItem(array $row): string
    {
        $output = '<div class="link_item">' . "\n"
                . '<div class="left_side">' . "\n"
                . '<img src="images/' . $row['image_url'] . '" alt="'
                . $row['title'] . '" title="' . $row['title'] . '" />' . "\n"
                . '<h3>' . $row['title'] . '</h3>' . "\n"
                . '</div>' . "\n"
                . '<div class="right_side">' . "\n";

        $xml = @new \SimpleXMLElement($row['links']);

        foreach ($xml->link as $link) {
            $output .= '<div class="link_link_item">' . "\n"
                    . '<span class="link_label">' . $link->label . ':</span>' . "\n"
                    . '<span class="link_link"><a href="'  . $link->url . '">' . $link->content . '</a></span>' . "\n"
                    . '</div>' . "\n";
        }

        $output .= '</div></div>' . "\n";

        return $output;
    }

    private function formatProjectItem(array $data): string
    {
        return '<h2>' . $data['long_title'] . '</h2>' . "\n"
             . '<img id="illus" src="images/' . $data['image_url'] . '"'
             . ' alt="' . $data['short_title'] . '" title="' . $data['short_title'] . '" />' . "\n"
             . '<div id="description">' . "\n"
             . $data['description'] . "\n"
             . '</div>';
    }
}
