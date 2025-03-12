<?php

/**
 * SQLite Database Class
 *
 * Modern replacement for the old MySQL class using PDO with SQLite
 *
 * @version    1.0.0
 * @package    default
 **/
class SQLite
{
    /**
     * @var PDO Database connection
     */
    private $pdo = null;
    
    /**
     * SQLite Database Connection
     *
     * @param string $dbPath Path to the SQLite database file
     * @return void
     **/
    public function __construct(string $dbPath)
    {
        try {
            $this->pdo = new PDO("sqlite:$dbPath", null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            
            // Enable foreign keys support
            $this->pdo->exec('PRAGMA foreign_keys = ON');
            
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    /**
     * Select Query
     *
     * Execute a SELECT query and return the statement
     *
     * @param string $table The table name
     * @param string $fields The comma separated fields names or '*'
     * @param string $clause Additional SQL clauses (WHERE, ORDER BY, etc)
     * @return PDOStatement
     **/
    public function select(string $table, string $fields, string $clause = ''): PDOStatement
    {
        $fields = ($fields == 'ALL') ? '*' : $fields;
        
        $query = "SELECT $fields FROM \"$table\"";
        if ($clause) {
            $query .= " $clause";
        }
        
        try {
            $stmt = $this->pdo->query($query);
            return $stmt;
        } catch (PDOException $e) {
            die("Select query failed: " . $e->getMessage());
        }
    }

    /**
     * Insert Query
     *
     * Execute a SQLite INSERT query with prepared statements
     *
     * @param string $table The table name
     * @param array $data Associative array of column => value pairs
     * @param bool $debug Whether to print the query
     * @return int|bool Last insert ID or false on failure
     **/
    public function insert(string $table, array $data, bool $debug = false)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $query = "INSERT INTO \"$table\" ($columns) VALUES ($placeholders)";
        
        if ($debug) {
            echo $query . PHP_EOL;
        }
        
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(array_values($data));
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            die("Insert query failed: " . $e->getMessage());
        }
    }

    /**
     * Update Query
     *
     * Execute a SQLite UPDATE query with prepared statements
     *
     * @param string $table The table name
     * @param array $data Associative array of column => value pairs to update
     * @param string $whereClause WHERE clause without the "WHERE" keyword
     * @param array $whereParams Values for the WHERE clause placeholders
     * @return int Number of affected rows
     **/
    public function update(string $table, array $data, string $whereClause, array $whereParams = []): int
    {
        $setParts = [];
        
        foreach ($data as $column => $value) {
            $setParts[] = "$column = ?";
        }
        
        $setClause = implode(', ', $setParts);
        $query = "UPDATE \"$table\" SET $setClause WHERE $whereClause";
        
        try {
            $stmt = $this->pdo->prepare($query);
            $values = array_merge(array_values($data), $whereParams);
            $stmt->execute($values);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            die("Update query failed: " . $e->getMessage());
        }
    }

    /**
     * Delete Query
     *
     * Execute a SQLite DELETE query with prepared statements
     * 
     * @param string $table Table name
     * @param string $whereClause WHERE clause without the "WHERE" keyword
     * @param array $params Values for placeholders
     * @return int Number of affected rows
     **/
    public function delete(string $table, string $whereClause, array $params = []): int
    {
        $query = "DELETE FROM \"$table\" WHERE $whereClause";
    
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            die("Delete query failed: " . $e->getMessage());
        }
    }
    
    /**
     * Execute a custom query with prepared statements
     *
     * @param string $query SQL query with placeholders
     * @param array $params Values for placeholders
     * @return PDOStatement
     */
    public function query(string $query, array $params = []): PDOStatement
    {
        try {
            if (empty($params)) {
                return $this->pdo->query($query);
            } else {
                $stmt = $this->pdo->prepare($query);
                $stmt->execute($params);
                return $stmt;
            }
        } catch (PDOException $e) {
            die("Query failed: " . $e->getMessage());
        }
    }
    
    /**
     * Get the PDO connection object
     *
     * @return PDO
     */
    public function getPdo(): PDO
    {
        return $this->pdo;
    }
    
    /**
     * Fetch the next row from a result set
     *
     * @param PDOStatement $stmt PDO statement
     * @return array|false Associative array or false if no more rows
     */
    public function fetchAssoc(PDOStatement $stmt)
    {
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get the total number of rows in a result set
     *
     * @param string $table The table name
     * @param string $whereClause Optional WHERE clause without the "WHERE" keyword
     * @param array $params Values for placeholders
     * @return int Row count
     */
    public function rowCount(string $table, string $whereClause = '', array $params = []): int
    {
        $query = "SELECT COUNT(*) as count FROM \"$table\"";
        
        if ($whereClause) {
            $query .= " WHERE $whereClause";
        }
        
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            die("Row count query failed: " . $e->getMessage());
        }
    }
}