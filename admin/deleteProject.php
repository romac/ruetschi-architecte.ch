<?php

error_reporting( E_ALL | E_STRICT );

require_once( 'db.inc.php' );

$db = Db::getInstance();

// $db->delete( 'RELATIONS', 'url = \'cite-du-genevrier\'' );
// $db->delete( 'REALISATIONS', 'short_title = \'Cité du Genévrier\'' );
// 
// $res = $db->select( 'REALISATIONS', '*' );
// while( $row = $db->fetchAssoc( $res ) ) print_r( $row );
// 
// 
// die();

$types = array(
    'realisations',
    'concours'
);

$type = ( !empty( $_GET[ 'type' ] ) ) ? $_GET[ 'type' ] : '';

if( !in_array( $type, $types, true ) || ( empty( $_GET[ 'id' ] ) && empty( $_POST[ 'id' ] ) ) )
{
    header( 'Location: index.php' );
}

$id      = !empty( $_GET[ 'id' ] ) ? $_GET[ 'id' ] : $_POST[ 'id' ];


$res = Db::getInstance()->select(
    strtoupper( $type ),
    '*',
    'WHERE id_' . $type . ' = ' . intval( $id ) . ' LIMIT 1'
);

$row = Db::getInstance()->fetchAssoc( $res );

mysql_free_result( $res );

$__type  = $type;
$__short = $row[ 'short_title' ];
$__long  = $row[ 'long_title' ];
$__desc  = $row[ 'description' ];
$__image = $row[ 'image_url' ];

if( !empty( $_POST[ 'type' ] )  && !empty( $_POST[ 'short' ] ) && !empty( $_POST[ 'long' ] ) && !empty( $_POST[ 'desc' ] ) ) {
    
    $__type  = $_POST[ 'type' ];
    $__short = $_POST[ 'short' ];
    $__long  = $_POST[ 'long' ];
    $__desc  = $_POST[ 'desc' ];
    $__image = $_POST[ 'image' ];
    
    $table    = strtoupper( $__type );
    $toUpdate = array( 
        'short_title' => mysql_real_escape_string( $__short ),
        'long_title'  => mysql_real_escape_string( $__long ),
        'description' => mysql_real_escape_string( $__desc ),
        'image_url'   => mysql_real_escape_string( $__image )
    );
    
    $db->update( $table, $toUpdate, '`id_' . strtolower( $type ) . '` = \'' . $id . '\'' );
}

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
    <head>
        <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
        <title>Ruetschi — Admin : <?php print ucfirst( $type ); ?></title>
        <style type="text/css">
            /* <![CDATA[ */
            
            BODY {
                font-family: Helvetica;
            }
            
            INPUT[type="text"] {
                width: 416px;
                padding-left: 5px;
                padding-top: 2px;
                padding-bottom: 2px;
            }
            
            SELECT {
                width: 424px;
            }
            
            TEXTAREA {
                width: 410px;
                padding: 5px;
            }
            
            TEXTAREA, INPUT, SELECT {
                border: 1px solid #ccc;
            }
            
            TEXTAREA:focus, INPUT:focus, SELECT:focus {
                border-color: red;
            }
            
            OPTION {
                border: 0px;
            }
            
            LEGEND {
                font-weight: bold;
            }
            
            FIELDSET {
                border: 0px;
                margin-bottom: 10px;
            }
            
            INPUT[type="submit"] {
                width: 100px;
                margin-left: 140px;
            }
            
            TD {
                width: auto;
            }
            
            LABEL {
                display: block;
                width: 120px;
            }
            
            /* ]]> */
        </style>
    </head>
    <body>
        <h1><?php print ucfirst( $type ); ?></h1>
        <form action="" method="post" accept-charset="utf-8">
            <input type="hidden" name="type" value="<?php print $type; ?>" />
            <fieldset>
                <table>
                    <tr>
                        <td>
                            <label>Short Title</label>
                        </td>
                        <td>
                            <input type="text" name="short" value="<?php print $__short; ?>" />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label>Long Title</label>
                        </td>
                        <td>
                            <input type="text" name="long" value="<?php print $__long; ?>" />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label>Image URL</label>
                        </td>
                        <td>
                            <input type="text" name="image" value="<?php print $__image; ?>" />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label>Description</label>
                        </td>
                        <td>
                            <textarea name="desc" value="" cols="50" rows="15"><?php print $__desc; ?></textarea>
                        </td>
                    </tr>
                </table>
            </fieldset>
            <input type="submit" value="Update" />
        </form>
    </body>
</html>