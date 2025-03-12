<?php
error_reporting(E_ALL | E_STRICT);

require_once('db.inc.php');

$db = Db::getInstance();

$types = [
    'realisations',
    'concours'
];

$type = (!empty($_GET['type'])) ? $_GET['type'] : '';

if (!in_array($type, $types, true) || (empty($_GET['id']) && empty($_POST['id']))) {
    header('Location: index.php');
    exit;
}

$id = !empty($_GET['id']) ? (int)$_GET['id'] : (int)$_POST['id'];

// Use a prepared statement approach for the select query
$res = $db->query(
    "SELECT * FROM \"" . strtoupper($type) . "\" WHERE id_" . $type . " = ? LIMIT 1",
    [$id]
);

$row = $db->fetchAssoc($res);

// Use the new freeResult method
$db->freeResult($res);

$__type  = $type;
$__short = $row['short_title'] ?? '';
$__long  = $row['long_title'] ?? '';
$__desc  = $row['description'] ?? '';
$__image = $row['image_url'] ?? '';

if (isset($_POST['type'], $_POST['short'], $_POST['long'], $_POST['desc']) &&
    !empty($_POST['type']) && !empty($_POST['short']) && !empty($_POST['long']) && !empty($_POST['desc'])) {
    
    $__type  = $_POST['type'];
    $__short = $_POST['short'];
    $__long  = $_POST['long'];
    $__desc  = $_POST['desc'];
    $__image = $_POST['image'] ?? '';
    
    $table = strtoupper($__type);
    
    // Use associative array for update data
    $toUpdate = [
        'short_title' => $__short,
        'long_title'  => $__long,
        'description' => $__desc,
        'image_url'   => $__image
    ];
    
    // Separate where clause and parameters for prepared statement
    $whereClause = 'id_' . $type . ' = ?';
    $whereParams = [$id];
    
    // Use the new update method with prepared statements
    $db->update($table, $toUpdate, $whereClause, $whereParams);
    
    // Redirect after successful update
    header("Location: index.php?success=1");
    exit;
}
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
    <head>
        <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
        <title>Ruetschi — Admin : <?php echo ucfirst($type); ?></title>
        <style type="text/css">
            label {
                display: block;
                margin: 15px 0 5px 0;
            }
            
            input, textarea {
                font-size: 1em;
                border: 1px solid #333;
                padding: 3px;
            }
            
            #submit {
                margin-top: 15px;
            }
        </style>
    </head>
    <body>
        <h1>Edit <?php echo ucfirst($type); ?></h1>

        <form action="<?php echo $_SERVER['PHP_SELF'] . '?type=' . $type; ?>" method="post">
            <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>" />
            <input type="hidden" name="id" value="<?php echo (int)$id; ?>" />
            
            <div>
                <label for="short">Short Title:</label>
                <input type="text" name="short" id="short" value="<?php echo htmlspecialchars($__short); ?>" size="30" />
            </div>
            
            <div>
                <label for="long">Long Title:</label>
                <input type="text" name="long" id="long" value="<?php echo htmlspecialchars($__long); ?>" size="60" />
            </div>
            
            <div>
                <label for="desc">Description:</label>
                <textarea name="desc" id="desc" cols="60" rows="20"><?php echo htmlspecialchars($__desc); ?></textarea>
            </div>
            
            <div>
                <label for="image">Image URL:</label>
                <input type="text" name="image" id="image" value="<?php echo htmlspecialchars($__image); ?>" size="60" />
            </div>
            
            <div>
                <input type="submit" id="submit" value="Update" />
            </div>
        </form>
    </body>
</html>