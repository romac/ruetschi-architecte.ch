<?php

namespace App\Models;

class PageModel
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getPage(string $pageName, string $id): array
    {
        $table = ($pageName === 'accueil') ? 'PAGES' : strtoupper($pageName);
        $fbMetas = [
            'og:site_name' => 'marc ruetschi architecte epfl - sia',
            'og:type' => 'website',
            'og:country-name' => 'Switzerland'
        ];
        $insertFbLike = false;
        $title = '';
        $content = '';

        if ($table === 'PAGES') {
            $result = $this->db->select($table, 'ALL', 'WHERE id_page = \'1\'');
            if ($this->db->rowCount($table, 'id_page = \'1\'') == 0) {
                return $this->get404Page();
            }

            $data = $this->db->fetchAssoc($result);
            $title = $data['title'];
            $content = $data['content'];

        } elseif ($table === 'LIENS') {
            $res = $this->db->select($table, 'ALL', 'LIMIT 0,30');
            $content = '';

            while ($row = $this->db->fetchAssoc($res)) {
                $content .= $this->formatLienItem($row);
            }

            $title = 'liens';

        } elseif ($table === 'REALISATIONS' || $table === 'CONCOURS') {
            if ($id === '0') {
                $pageId = ($table === 'REALISATIONS') ? 2 : 3;
                $result = $this->db->select('PAGES', 'ALL', "WHERE id_page = '$pageId'");
                $data = $this->db->fetchAssoc($result);
                $title = $data['title'];
                $content = $data['content'];
            } else {
                $result = $this->db->select(
                    'RELATIONS',
                    'id_record',
                    "WHERE url = '$id' AND page = '" . strtolower($table) . "' LIMIT 1"
                );
                $idData = $this->db->fetchAssoc($result);

                if (!$idData) {
                    return $this->get404Page();
                }

                $recordId = $idData['id_record'];
                $result = $this->db->select(
                    $table,
                    'ALL',
                    "WHERE id_" . strtolower($table) . " = '$recordId'"
                );

                if ($this->db->rowCount($table, "id_" . strtolower($table) . " = '$recordId'") == 0) {
                    return $this->get404Page();
                }

                $data = $this->db->fetchAssoc($result);
                $title = $data['short_title'];
                $content = $this->formatProjectItem($data);

                $insertFbLike = true;
                $fbMetas['og:title'] = $data['short_title'];
                $fbMetas['og:description'] = strip_tags($data['description']);
                $fbMetas['og:image'] = 'http://www.ruetschi-architecte.ch/images/' . $data['image_url'];

                $pageResult = $this->db->select('PAGES', 'title', "WHERE url = '$pageName'");
                $pageData = $this->db->fetchAssoc($pageResult);
                $title = $pageData['title'] . ' - ' . $title;
            }
        } else {
            return $this->get404Page();
        }

        return [
            'title' => $title,
            'content' => $content,
            'fbMetas' => $fbMetas,
            'insertFbLike' => $insertFbLike
        ];
    }

    private function formatLienItem(array $row): string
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

    private function get404Page(): array
    {
        header("HTTP/1.0 404 Not Found");
        return [
            'title' => 'Page non trouvée!',
            'content' => '<h2>Page non trouvée!</h2>' . "\n"
                        . '<p>La page que vous avez demandée ( <em>'
                        . $_SERVER['REQUEST_URI']
                        . '</em> ) n\'existe pas!<br /><br />' . "\n"
                        . '<a href="/">Retour à l\'accueil</a>.</p>' . "\n",
            'fbMetas' => [
                'og:site_name' => 'marc ruetschi architecte epfl - sia',
                'og:type' => 'website',
                'og:country-name' => 'Switzerland'
            ],
            'insertFbLike' => false
        ];
    }
}
