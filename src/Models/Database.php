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

    public function select(string $table, string $fields, string $clause = ''): \PDOStatement
    {
        $fields = ($fields === 'ALL') ? '*' : $fields;

        $query = "SELECT $fields FROM \"$table\"";
        if ($clause) {
            $query .= " $clause";
        }

        try {
            $stmt = $this->pdo->query($query);
            return $stmt;
        } catch (\PDOException $e) {
            die("Select query failed: " . $e->getMessage());
        }
    }

    public function fetchAssoc(\PDOStatement $stmt)
    {
        return $stmt->fetch();
    }

    public function rowCount(string $table, string $whereClause = ''): int
    {
        $query = "SELECT COUNT(*) as count FROM \"$table\"";

        if ($whereClause) {
            $query .= " WHERE $whereClause";
        }

        try {
            $stmt = $this->pdo->query($query);
            return (int)$stmt->fetchColumn();
        } catch (\PDOException $e) {
            die("Row count query failed: " . $e->getMessage());
        }
    }
}
