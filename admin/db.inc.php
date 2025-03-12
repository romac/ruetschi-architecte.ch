<?php

require_once('../classes/SQLite.class.php');

class Db extends SQLite
{
    /**
     * Database file path
     */
    private static string $dbPath;
    
    /**
     * A reference to this class instance.
     *
     * @var Db|null
     */
    private static ?Db $_instance = null;

    /**
     * Creates or returns the only instance of the Db class.
     *
     * @return Db the only instance of the Db class.
     */
    public static function getInstance(): Db
    {
        if (!is_object(self::$_instance)) {
            $config = require_once('../config.php');
            self::$dbPath = $config['db_path'];
            
            // Create data directory if it doesn't exist
            $dataDir = dirname(self::$dbPath);
            if (!is_dir($dataDir)) {
                mkdir($dataDir, 0755, true);
            }
            
            self::$_instance = new self(self::$dbPath);
        }
        
        return self::$_instance;
    }
    
    /**
     * Convert a string to a URL-friendly slug
     * 
     * @param string $str Input string
     * @return string URL-friendly slug
     */
    public function slug(string $str): string
    {
        // Set locale for transliteration
        setlocale(LC_ALL, 'fr_CH.UTF-8');
        
        // Replace spaces and quotes
        $str = str_replace(
            [' ', '\'', '"'],
            ['-', '', ''],
            $str
        );
        
        // Convert to lowercase and transliterate special characters
        $str = mb_strtolower($str, 'UTF-8');
        $str = transliterator_transliterate('Any-Latin; Latin-ASCII', $str);
        
        // Remove any remaining non-alphanumeric characters except hyphens
        $str = preg_replace('/[^a-z0-9\-]/', '', $str);
        
        // Remove multiple consecutive hyphens
        $str = preg_replace('/-+/', '-', $str);
        
        return trim($str, '-');
    }
    
    /**
     * Free a result set (compatibility method, not needed with PDO)
     * 
     * @param PDOStatement $stmt PDO statement
     * @return bool Always true
     */
    public function freeResult(PDOStatement $stmt): bool
    {
        $stmt->closeCursor();
        return true;
    }
}