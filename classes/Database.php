<?php
// HAPUS baris ini karena akan menyebabkan error path
// require_once '../config/config.php';

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $conn;
    
    public function __construct() {
        // Gunakan nilai default atau ambil dari konstanta jika ada
        if (defined('Config::DB_HOST')) {
            $this->host = Config::DB_HOST;
            $this->db_name = Config::DB_NAME;
            $this->username = Config::DB_USER;
            $this->password = Config::DB_PASS;
        } else {
            // Fallback values
            $this->host = "localhost";
            $this->db_name = "1310info";
            $this->username = "root";
            $this->password = "";
        }
    }
    
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8");
        } catch(Exception $e) {
            echo "Connection error: " . $e->getMessage();
        }
        
        return $this->conn;
    }
}
?>