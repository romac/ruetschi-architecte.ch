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

// Use prepared statement for the select query
$res = $db->query(
    "SELECT * FROM \"" . strtoupper($type) . "\" WHERE id_" . $type . " = ? LIMIT 1",
    [$id]
);

$row = $db->fetchAssoc($res);

// Close the cursor
$db->freeResult($res);

// If form was submitted, delete the project
if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
    // First delete from the main table
    $db->delete(
        strtoupper($type),
        'id_' . $type . ' = ?',
        [$id]
    );
    
    // Then delete from RELATIONS table
    $db->delete(
        'RELATIONS',
        'id_record = ? AND page = ?',
        [$id, $type]
    );
    
    // Redirect after successful deletion
    header("Location: index.php?deleted=1");
    exit;
}

// Prepare data for display
$__type  = $type;
$__short = $row['short_title'] ?? '';
$__long  = $row['long_title'] ?? '';
$__desc  = $row['description'] ?? '';
$__image = $row['image_url'] ?? '';
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
    <head>
        <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
        <title>Ruetschi — Admin : Delete <?php echo ucfirst($type); ?></title>
        <style type="text/css">
            .project-details {
                margin: 20px 0;
                padding: 15px;
                background-color: #f5f5f5;
                border: 1px solid #ddd;
            }
            
            .project-details h2 {
                margin-top: 0;
            }
            
            .warning {
                color: #c00;
                font-weight: bold;
            }
            
            .buttons {
                margin-top: 20px;
            }
            
            .buttons button {
                padding: 5px 15px;
                margin-right: 10px;
            }
        </style>
    </head>
    <body>
        <h1>Delete <?php echo ucfirst($type); ?></h1>
        
        <div class="project-details">
            <h2><?php echo htmlspecialchars($__short); ?></h2>
            <h3><?php echo htmlspecialchars($__long); ?></h3>
            <p><?php echo nl2br(htmlspecialchars($__desc)); ?></p>
            <?php if (!empty($__image)): ?>
            <p>Image: <?php echo htmlspecialchars($__image); ?></p>
            <?php endif; ?>
        </div>
        
        <p class="warning">Are you sure you want to delete this <?php echo $type; ?>? This action cannot be undone.</p>
        
        <form action="<?php echo $_SERVER['PHP_SELF'] . '?type=' . $type; ?>" method="post">
            <input type="hidden" name="id" value="<?php echo (int)$id; ?>" />
            <input type="hidden" name="confirm" value="yes" />
            
            <div class="buttons">
                <button type="submit">Yes, Delete</button>
                <a href="index.php"><button type="button">Cancel</button></a>
            </div>
        </form>
    </body>
</html>