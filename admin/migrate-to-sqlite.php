<?php
/**
 * Migrate from MySQL to SQLite
 * 
 * This script transfers all data from the MySQL database to the new SQLite database.
 * Run it once to perform the migration.
 */

// Set display errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Load the old MySQL configuration
$mysqlConfig = [
    'host'     => 'localhost',
    'db'       => 'ruetschi-architectecom',
    'user'     => 'sysruetschi',
    'password' => 'PiagoLupatif',
];

// Load the new SQLite configuration
$config = require_once('../config.php');
$sqliteDbPath = $config['db_path'];

// Create data directory if it doesn't exist
$dataDir = dirname($sqliteDbPath);
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

// Connect to MySQL
try {
    $mysql = new PDO(
        "mysql:host={$mysqlConfig['host']};dbname={$mysqlConfig['db']};charset=utf8",
        $mysqlConfig['user'],
        $mysqlConfig['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "Connected to MySQL database.<br>\n";
} catch (PDOException $e) {
    die("MySQL connection failed: " . $e->getMessage());
}

// Connect to or create SQLite database
try {
    $sqlite = new PDO("sqlite:$sqliteDbPath", null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "Connected to SQLite database.<br>\n";
} catch (PDOException $e) {
    die("SQLite connection failed: " . $e->getMessage());
}

// Create SQLite tables
$createTablesSql = [
    'CONCOURS' => "CREATE TABLE IF NOT EXISTS CONCOURS (
                    id_concours INTEGER PRIMARY KEY AUTOINCREMENT,
                    short_title TEXT NOT NULL,
                    long_title TEXT NOT NULL,
                    description TEXT NOT NULL,
                    image_url TEXT NOT NULL
                )",
    'LIENS' => "CREATE TABLE IF NOT EXISTS LIENS (
                id_lien INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                links TEXT NOT NULL,
                image_url TEXT NOT NULL
            )",
    'PAGES' => "CREATE TABLE IF NOT EXISTS PAGES (
                id_page INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                content TEXT NOT NULL,
                url TEXT NOT NULL
            )",
    'REALISATIONS' => "CREATE TABLE IF NOT EXISTS REALISATIONS (
                        id_realisations INTEGER PRIMARY KEY AUTOINCREMENT,
                        short_title TEXT NOT NULL,
                        long_title TEXT NOT NULL,
                        description TEXT NOT NULL,
                        image_url TEXT NOT NULL
                    )",
    'RELATIONS' => "CREATE TABLE IF NOT EXISTS RELATIONS (
                    id_relation INTEGER PRIMARY KEY AUTOINCREMENT,
                    id_record INTEGER NOT NULL,
                    url TEXT NOT NULL,
                    page TEXT NOT NULL
                )"
];

foreach ($createTablesSql as $table => $sql) {
    try {
        $sqlite->exec($sql);
        echo "Created SQLite table: $table<br>\n";
    } catch (PDOException $e) {
        echo "Error creating table $table: " . $e->getMessage() . "<br>\n";
    }
}

// Function to migrate a table
function migrateTable($mysql, $sqlite, $tableName, $columns) {
    echo "<h3>Migrating table: $tableName</h3>\n";
    
    // Get data from MySQL
    $query = "SELECT * FROM `$tableName`";
    $mysqlStmt = $mysql->query($query);
    $rows = $mysqlStmt->fetchAll(PDO::FETCH_ASSOC);
    $rowCount = count($rows);
    
    echo "Found $rowCount rows in MySQL $tableName table.<br>\n";
    
    if ($rowCount === 0) {
        echo "No data to migrate for $tableName.<br>\n";
        return;
    }
    
    // Begin transaction for bulk insert
    $sqlite->beginTransaction();
    
    try {
        // Prepare SQLite insert statement
        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $columnList = implode(', ', $columns);
        $insertSql = "INSERT INTO $tableName ($columnList) VALUES ($placeholders)";
        $stmt = $sqlite->prepare($insertSql);
        
        // Insert each row
        $migratedCount = 0;
        foreach ($rows as $row) {
            $values = [];
            foreach ($columns as $column) {
                $values[] = $row[$column];
            }
            
            $stmt->execute($values);
            $migratedCount++;
        }
        
        // Commit transaction
        $sqlite->commit();
        echo "Successfully migrated $migratedCount rows to SQLite $tableName table.<br>\n";
    } catch (PDOException $e) {
        $sqlite->rollBack();
        echo "Error during migration of $tableName: " . $e->getMessage() . "<br>\n";
    }
}

// Migrate each table
migrateTable($mysql, $sqlite, 'CONCOURS', ['id_concours', 'short_title', 'long_title', 'description', 'image_url']);
migrateTable($mysql, $sqlite, 'LIENS', ['id_lien', 'title', 'links', 'image_url']);
migrateTable($mysql, $sqlite, 'PAGES', ['id_page', 'title', 'content', 'url']);
migrateTable($mysql, $sqlite, 'REALISATIONS', ['id_realisations', 'short_title', 'long_title', 'description', 'image_url']);
migrateTable($mysql, $sqlite, 'RELATIONS', ['id_relation', 'id_record', 'url', 'page']);

echo "<h2>Migration completed successfully!</h2>";
echo "You can now use the new SQLite database at: $sqliteDbPath<br>\n";
echo "Please make sure to update your application to use the new SQLite database.<br>\n";