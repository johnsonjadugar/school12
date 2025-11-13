<?php
/**
 * Database Class
 *
 * Handles database connections and operations using PDO
 * Provides methods for executing queries, prepared statements, and transactions
 *
 * @version 1.0.0
 */

class Database
{
    private static $instance = null;
    private $pdo;
    private $stmt;
    private $error;

    /**
     * Constructor - establishes database connection
     */
    private function __construct()
    {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $options = [
                PDO::ATTR_PERSISTENT => true,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            error_log('Database Connection Error: ' . $e->getMessage());
            // Don't throw exception - allow application to continue without database
            $this->pdo = null;
        }
    }

    /**
     * Get singleton instance of Database class
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Prepare SQL statement
     */
    public function query($sql)
    {
        if ($this->pdo === null) {
            throw new Exception('Database connection not available');
        }
        $this->stmt = $this->pdo->prepare($sql);
        return $this;
    }

    /**
     * Bind parameters to prepared statement
     */
    public function bind($param, $value, $type = null)
    {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }

        $this->stmt->bindValue($param, $value, $type);
        return $this;
    }

    /**
     * Execute prepared statement
     */
    public function execute()
    {
        try {
            return $this->stmt->execute();
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            error_log('Database Execute Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get result set as array of objects
     */
    public function resultSet()
    {
        $this->execute();
        return $this->stmt->fetchAll();
    }

    /**
     * Get single result as object
     */
    public function single()
    {
        $this->execute();
        return $this->stmt->fetch();
    }

    /**
     * Get row count
     */
    public function rowCount()
    {
        return $this->stmt->rowCount();
    }

    /**
     * Get last inserted ID
     */
    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * Begin transaction
     */
    public function beginTransaction()
    {
        return $this->pdo->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public function commit()
    {
        return $this->pdo->commit();
    }

    /**
     * Rollback transaction
     */
    public function rollback()
    {
        return $this->pdo->rollback();
    }

    /**
     * Check if in transaction
     */
    public function inTransaction()
    {
        return $this->pdo->inTransaction();
    }

    /**
     * Get error message
     */
    public function getError()
    {
        return $this->error;
    }

    /**
     * Close database connection
     */
    public function close()
    {
        $this->pdo = null;
    }

    /**
     * Sanitize input data
     */
    public function sanitize($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->sanitize($value);
            }
            return $data;
        }

        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Execute raw SQL query (use with caution)
     */
    public function rawQuery($sql)
    {
        try {
            return $this->pdo->query($sql);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            error_log('Database Raw Query Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get PDO instance for advanced operations
     */
    public function getPDO()
    {
        return $this->pdo;
    }
}