<?php
/**
 * Database Connection Class
 * Handles database connection and provides mysqli instance
 */
class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "student_system";
    private $conn;
    
    /**
     * Constructor - Establishes database connection
     */
    public function __construct() {
        $this->connect();
    }
    
    /**
     * Create database connection
     * @return void
     */
    private function connect() {
        $this->conn = new mysqli($this->host, $this->username, $this->password);
        
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        
        // Create database if it doesn't exist
        $sql = "CREATE DATABASE IF NOT EXISTS " . $this->dbname;
        if ($this->conn->query($sql) === TRUE) {
            $this->conn->select_db($this->dbname);
        } else {
            die("Error creating database: " . $this->conn->error);
        }
    }
    
    /**
     * Get mysqli connection instance
     * @return mysqli
     */
    public function getConnection() {
        return $this->conn;
    }
    
    /**
     * Close database connection
     * @return void
     */
    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
    
    /**
     * Execute a query
     * @param string $sql
     * @return mixed
     */
    public function query($sql) {
        return $this->conn->query($sql);
    }
    
    /**
     * Escape string for safe SQL queries
     * @param string $value
     * @return string
     */
    public function escape($value) {
        return $this->conn->real_escape_string($value);
    }
}
?>