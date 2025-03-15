<?php

error_reporting( E_ALL );

$c = include('config.php');

define('PAGE_REGEX', '@/([a-z]*)(/([a-zA-z0-9-]*)){0,1}(\.html|\.htm|/)*$@');

$pageName = 'accueil';
$id       = '0';

if(!empty($_SERVER['REQUEST_URI']) && $_SERVER['REQUEST_URI'] !== '/' && preg_match(PAGE_REGEX, $_SERVER['REQUEST_URI'], $matches))
{
    $pageName = $matches[1] ?? 'accueil';
    $id       = $matches[3] ?? '0';
}

if ($id == '') {
        $id = '0';
}

require_once('classes/SQLite.class.php');
require_once('classes/Page.class.php');
require_once('classes/Menu.class.php');

$sql  = new SQLite($c['db_path']);
$page = new Page($pageName, $id, $sql);
$menu = new Menu($sql, $pageName);

include('template.php');
