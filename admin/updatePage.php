<?php

if( !isset( $_POST[ 'id_page' ] ) && !isset( $_GET[ 'id' ] ) ) {
    
    header( 'Location: index.php' );
}

require_once( 'db.inc.php' );

$db = Db::getInstance();

if( !isset( $_POST[ 'id_page' ] ) ) {
    
    extract( $db->fetchAssoc(
        $db->select( 'PAGES', '*', 'WHERE id_page = \'' . mysql_real_escape_string( $_GET[ 'id' ] ) . '\'' )
    ) );

} else {
    
    $id = $_POST[ 'id_page' ];
    
    $db->update(
        'PAGES',
        array(
            'title'   => mysql_real_escape_string( $_POST[ 'title' ] ),
            'content' => mysql_real_escape_string( $_POST[ 'content' ] )
        ),
        'id_page = \'' . mysql_real_escape_string( $id ) . '\' LIMIT 1'
    );
}

?>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <head profile="http://gmpg.org/xfn/11">
        <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
        <title>Update page</title>
    </head>
    <body>
        <form action="updatePage.php" method="post" accept-charset="utf-8">
            <input type="hidden" name="id_page" value="<?php print $id_page; ?>" id="id_page" />
            <label for="title">Title</label>
            <br />
            <input type="text" name="title" value="<?php print $title; ?>" id="title" />
            <br /><br />
            <label for="content">Content</label>
            <br />
            <textarea name="content" rows="29" cols="80"><?php print htmlspecialchars( $content, ENT_NOQUOTES, 'UTF-8' ); ?></textarea>
            <br /><br />
            <input type="submit" value="Update" />
        </form>
    </body>
</html>