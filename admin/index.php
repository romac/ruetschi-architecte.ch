<?php
header('Content-Type: text/html; charset=utf-8');

require_once('db.inc.php');

/**
 * Fetch all pages from the database
 * 
 * @return array Array of pages with ID as key and title as value
 */
function fetchPages(): array
{
    $db = Db::getInstance();
    $res = $db->select(
        'PAGES',
        'id_page as id, title'
    );
    
    $pages = [];
    
    while ($row = $db->fetchAssoc($res)) {
        $pages[$row['id']] = $row['title'];
    }
    
    $db->freeResult($res);
    
    return $pages;
}

/**
 * Fetch records of a specific type from the database
 * 
 * @param string $type Type of records to fetch (realisations or concours)
 * @return array Array of records with ID as key and name as value
 */
function fetchRecords(string $type): array
{
    $db = Db::getInstance();
    $res = $db->select(
        strtoupper($type),
        'id_' . $type . ' as id, short_title as name',
        'ORDER BY id_' . $type . ' DESC'
    );
    
    $rows = [];
    
    while ($row = $db->fetchAssoc($res)) {
        $rows[$row['id']] = $row['name'];
    }
    
    $db->freeResult($res);
    
    return $rows;
}

/**
 * Fetch all links from the database
 * 
 * @return array Array of links with ID as key and title as value
 */
function fetchLinks(): array
{
    $db = Db::getInstance();
    $res = $db->select('LIENS', '*');
    $liens = [];
    
    while ($row = $db->fetchAssoc($res)) {
        $liens[$row['id_lien']] = $row['title'];
    }
    
    $db->freeResult($res);
    
    return $liens;
}

// Fetch data
$realisations = fetchRecords('realisations');
$concours     = fetchRecords('concours');
$liens        = fetchLinks();
$pages        = fetchPages();

// Display success message if requested
$successMessage = '';
if (isset($_GET['success'])) {
    $successMessage = '<div class="success">Operation completed successfully!</div>';
} elseif (isset($_GET['deleted'])) {
    $successMessage = '<div class="success">Item deleted successfully!</div>';
}
?><!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ruetschi — Admin</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                margin: 0;
                padding: 20px;
            }
            h1 {
                border-bottom: 1px solid #ddd;
                padding-bottom: 10px;
            }
            h2 {
                margin-top: 20px;
                border-bottom: 1px solid #eee;
                padding-bottom: 5px;
            }
            ul {
                list-style: none;
                padding: 0;
            }
            li {
                margin-bottom: 8px;
                padding: 5px;
                border-bottom: 1px solid #f5f5f5;
            }
            a {
                text-decoration: none;
                color: #0066cc;
            }
            a:hover {
                text-decoration: underline;
            }
            .delete-link {
                color: #cc0000;
                margin-left: 10px;
                font-size: 0.8em;
            }
            .add-link {
                display: inline-block;
                margin-bottom: 10px;
                background-color: #f5f5f5;
                padding: 5px 10px;
                border-radius: 3px;
            }
            .success {
                background-color: #dff0d8;
                color: #3c763d;
                padding: 10px;
                margin-bottom: 20px;
                border-radius: 4px;
            }
        </style>
    </head>
    <body>
        <h1>Ruetschi — Admin</h1>
        
        <?php echo $successMessage; ?>
        
        <h2>Pages</h2>
        <ul id="pages">
        <?php foreach ($pages as $id => $title): ?>
            <li id="page_<?php echo $id; ?>">
                <a href="updatePage.php?id=<?php echo $id; ?>"><?php echo htmlspecialchars($title); ?></a>
            </li>
        <?php endforeach; ?>
        </ul>
        
        <h2>Réalisations</h2>
        <a href="addProject.php?type=realisations" class="add-link">Ajouter une réalisation</a>
        <ul id="realisations">
        <?php foreach ($realisations as $id => $name): ?>
            <li id="realisation_<?php echo $id; ?>">
                <a href="updateProject.php?type=realisations&amp;id=<?php echo $id; ?>"><?php echo htmlspecialchars($name); ?></a>
                <a href="deleteProject.php?type=realisations&amp;id=<?php echo $id; ?>" class="delete-link">[Supprimer]</a>
            </li>
        <?php endforeach; ?>
        </ul>
        
        <h2>Concours</h2>
        <a href="addProject.php?type=concours" class="add-link">Ajouter un concours</a>
        <ul id="concours">
        <?php foreach ($concours as $id => $name): ?>
            <li id="concour_<?php echo $id; ?>">
                <a href="updateProject.php?type=concours&amp;id=<?php echo $id; ?>"><?php echo htmlspecialchars($name); ?></a>
                <a href="deleteProject.php?type=concours&amp;id=<?php echo $id; ?>" class="delete-link">[Supprimer]</a>
            </li>
        <?php endforeach; ?>
        </ul>
        
        <h2>Liens</h2>
        <a href="addLink.php" class="add-link">Ajouter un lien</a>
        <ul id="liens">
        <?php foreach ($liens as $id => $name): ?>
            <li id="lien_<?php echo $id; ?>">
                <a href="updateLink.php?id=<?php echo $id; ?>"><?php echo htmlspecialchars($name); ?></a>
            </li>
        <?php endforeach; ?>
        </ul>
    </body>
</html>