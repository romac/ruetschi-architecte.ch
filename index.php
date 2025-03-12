<?php

error_reporting( E_ALL );

define( 'RA_BASE_URL', 'http://ruetschi-architecte.orb.local' );

// if( substr( $_SERVER[ 'HTTP_HOST' ], 0, 3 ) !== 'www' || substr( $_SERVER[ 'HTTP_HOST' ], -2 ) !== 'ch' ) {
//
//     // Permanent redirection
//     header( 'HTTP/1.1 301 Moved Permanently' );
//     header( 'Location: ' . RA_BASE_URL . $_SERVER[ 'REQUEST_URI' ] );
//     exit();
// }

define( 'PAGE_REGEX', '@/([a-z]*)(/([a-zA-z0-9-]*)){0,1}(\.html|\.htm|/)*$@' );

if( !empty( $_SERVER[ 'PATH_INFO' ] ) && $_SERVER[ 'PATH_INFO' ] !== '/' && preg_match( PAGE_REGEX, $_SERVER[ 'PATH_INFO' ], $matches ) )
{
    $_GET[ 'page' ] = $matches[ 1 ];
    $_GET[ 'id' ]   = $matches[ 3 ];
}

require_once( 'classes/MySql.class.php' );
require_once( 'classes/Page.class.php' );
require_once( 'classes/Menu.class.php' );
require_once( 'classes/Temp.class.php' );

$c = include( 'config.php' );

$sql = new MySql( $c[ 'host' ], $c[ 'db' ], $c[ 'user' ], $c[ 'password' ] );
$sql->query( 'SET NAMES UTF8' );

$pageName = ( isset( $_GET[ 'page' ] ) && !empty( $_GET[ 'page' ] ) ) ? $_GET[ 'page' ] : 'accueil';
$id       = ( isset( $_GET[  'id'  ] ) && !empty( $_GET[  'id'  ] ) ) ? $_GET[  'id'  ] : '0';

$page = new Page( $pageName, $id, $sql );
$menu = new Menu( $sql, $pageName );
$temp = new Temp( $pageName . ( $id ? '/' . $id : '' ) );

// if( $temp->newCache() && !$page->noCache )
// {
//     ob_start();
//
//     require_once( 'template.php' );
//
//     $temp->generateTempFile();
// }
//
// if( !$page->noCache )
// {
//     print( file_get_contents( $temp->getTempFile() ) );
// }
// else
// {
//     require_once( 'template.php' );
// }

include( 'template.php' );
