<?php

error_reporting( E_ALL | E_STRICT );

$c = include('config.php');

define('PAGE_REGEX', '@/([a-z]*)(/([a-zA-z0-9-]*)){0,1}(\.html|\.htm|/)*$@');

if(!empty($_SERVER['PATH_INFO']) && $_SERVER['PATH_INFO'] !== '/' && preg_match(PAGE_REGEX, $_SERVER['PATH_INFO'], $matches))
{
    $_GET['page'] = $matches[1];
    $_GET['id']   = $matches[3];
}

require_once('classes/SQLite.class.php');
require_once('classes/Page.class.php');
require_once('classes/Menu.class.php');
require_once('classes/Temp.class.php');

$sql = new SQLite($c['db_path']);

$pageName = (isset($_GET['page']) && !empty($_GET['page'])) ? $_GET['page'] : 'accueil';
$id       = (isset($_GET['id'])   && !empty($_GET['id']))   ? $_GET['id']   : '0';

$page = new Page($pageName, $id, $sql);
$menu = new Menu($sql, $pageName);
// $temp = new Temp($pageName . ($id ? '/' . $id : ''));

include('template.php');
