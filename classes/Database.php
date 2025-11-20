<?php
class Database {
    private $host;
    private $user;
    private $pass;
    private $dbname;
    private $conn;
    
    public function __construct() {
        $this->host = Config::DB_HOST;
        $this->user = Config::DB_USER;
        $this->pass = Config::DB_PASS;
        $this->dbname = Config::DB_NAME;
        $this->connect();
    }
    
    private function connect() {
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8mb4");
            
        } catch (Exception $e) {
            die("Database error: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public function query($sql) {
        return $this->conn->query($sql);
    }
    
    public function escape($value) {
        return $this->conn->real_escape_string($value);
    }
    
    public function insertId() {
        return $this->conn->insert_id;
    }
}
?>