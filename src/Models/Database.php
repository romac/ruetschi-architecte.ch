<?php

namespace App\Models;

class Database
{
    private \PDO $pdo;

    public function __construct(string $dbPath)
    {
        try {
            $this->pdo = new \PDO("sqlite:$dbPath", null, null, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ]);

            // Enable foreign keys support
            $this->pdo->exec('PRAGMA foreign_keys = ON');
        } catch (\PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public function select(string $table, string $fields, string $clause = '', array $values = array()): \PDOStatement
    {
        $query = "SELECT $fields FROM \"$table\"";

        if ($clause) {
            $query .= " $clause";
        }

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($values);
            return $stmt;
        } catch (\PDOException $e) {
            die("Select query failed: " . $e->getMessage());
        }
    }
}
