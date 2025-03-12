<?php

error_reporting( E_ALL | E_STRICT );

require_once( 'db.inc.php' );

$db = Db::getInstance();
// 
// $db->delete( 'RELATIONS', 'url = \'cepv\'' );
// $res = $db->select( 'RELATIONS', '*' );
// // while( $row = $db->fetchAssoc( $res ) ) print_r( $row );
// 
// $db->delete( 'REALISATIONS', 'short_title = \'cepv\'' );
// die();

$types = array(
    'realisations',
    'concours'
);

$type = ( !empty( $_GET[ 'type' ] ) ) ? $_GET[ 'type' ] : '';

if( !in_array( $type, $types, true ) ) {
    
    header( 'Location: index.php' );
}

    
    $__type  = '';
    $__short = '';
    $__long  = '';
    $__desc  = '';
    $__image = '';

if( isset(  $_POST[ 'type' ] )  && isset(  $_POST[ 'short' ] ) && isset(  $_POST[ 'long' ] ) && isset(  $_POST[ 'desc' ] ) &&
    !empty( $_POST[ 'type' ] )  && !empty( $_POST[ 'short' ] ) && !empty( $_POST[ 'long' ] ) && !empty( $_POST[ 'desc' ] ) ) {
    
    $__type  = $_POST[ 'type' ];
    $__short = $_POST[ 'short' ];
    $__long  = $_POST[ 'long' ];
    $__desc  = $_POST[ 'desc' ];
    $__image = $_POST[ 'image' ];
    
    $table    = strtoupper( $__type );
    $toInsert = array( 
        'short_title' => $__short,
        'long_title'  => $__long,
        'description' => $__desc,
        'image_url'   => $__image
    );
    
    $fields = array();
    $values = array();
    
    foreach( $toInsert as $field => $value ) {
        
        $fields[] .= $field;
        $values[] .= '\'' . mysql_real_escape_string( $value ) . '\'';
    }
    
    $fields = implode( ', ', $fields );
    $values = implode( ', ', $values );
    
    $db->insert( $table, $fields, $values, false );
    
    $__id = mysql_insert_id();
    
    $url = $db->slug( $__short );
    
    $db->insert(
        'RELATIONS',
        'id_record, url, page',
        '\'' . $__id . '\', \'' . $url . '\', \'' . $__type . '\'',
        false
    );
    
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
            <input type="submit" value="Add" />
        </form>
    </body>
</html>