<?php

header( 'Content-Type: text/html; charset=utf8' );

require_once( 'db.inc.php' );

function fetchPages()
{
    $res = Db::getInstance()->select(
        'PAGES',
        'id_page as id, title'
    );
    
    $pages = array();
    
    while( $row = Db::getInstance()->fetchAssoc( $res ) ) {

        $pages[ $row[ 'id' ] ] = $row[ 'title' ];
    }
    
    mysql_free_result( $res );
    
    return $pages;
}

function fetchRecords( $type )
{
    $res = Db::getInstance()->select(
        strtoupper( $type ),
        'id_' . $type . ' as id, short_title as name',
        'ORDER BY id_' . $type . ' DESC'
    );
    
    $rows = array();
    
    while( $row = Db::getInstance()->fetchAssoc( $res ) ) {

        $rows[ $row[ 'id' ] ] = $row[ 'name' ];
    }
    
    mysql_free_result( $res );
    
    return $rows;
}

function fetchLinks()
{
    $res   = Db::getInstance()->select( 'LIENS', '*' );
    $liens = array();
    
    while( $row = Db::getInstance()->fetchAssoc( $res ) ) {
        
        $liens[ $row[ 'id_lien' ] ] = $row[ 'title' ];
    }
    
    Db::getInstance()->freeResult( $res );
    
    return $liens;
}

$realisations = fetchRecords( 'realisations' );
$concours     = fetchRecords( 'concours' );
$liens        = fetchLinks();
$pages        = fetchPages();

?>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <head profile="http://gmpg.org/xfn/11">
        <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
        <title>Update page</title>
    </head>
    <body>
        
        <h1>Ruetschi — Admin</h1>
        <h2>Pages</h2>
        <ul id="pages">
        <?php foreach( $pages as $id => $title ) { ?>
            <li id="page_<?php print $id; ?>">
                <a href="updatePage.php?id=<?php print $id; ?>"><?php print $title; ?></a>
            </li>
        <?php } ?>
        </ul>
        <h2>Réalisations</h2>
        <a href="addProject.php?type=realisations">Ajouter une réalisation</a>
        <ul id="realisations">
        <?php foreach( $realisations as $id => $name ) { ?>
            <li id="realisation_<?php print $id; ?>">
                <a href="updateProject.php?type=realisations&amp;id=<?php print $id; ?>"><?php print $name; ?></a>
                <a href="deleteProject.php?type=realisations&amp;id=<?php print $id; ?>">[x]</a>
            </li>
        <?php } ?>
        </ul>
        <h2>Concours</h2>
        <a href="addProject.php?type=concours">Ajouter un concours</a>
        <ul id="concours">
        <?php foreach( $concours as $id => $name ) { ?>
            <li id="concour_<?php print $id; ?>">
                <a href="updateProject.php?type=concours&amp;id=<?php print $id; ?>"><?php print $name; ?></a>
				<a href="deleteProject.php?type=concours&amp;id=<?php print $id; ?>">[x]</a>
            </li>
        <?php } ?>
        </ul>
        <h2>Liens</h2>
        <a href="addLink.php">Ajouter un lien</a>
        <ul id="liens">
        <?php foreach( $liens as $id => $name ) { ?>
            <li id="lien_<?php print $id; ?>">
                <a href="updateLink.php?id=<?php print $id; ?>"><?php print $name; ?></a>
            </li>
        <?php } ?>
        </ul>
    </body>
</html>