<?php
// =============================================
// CONFIGURASI SISTEM ANTRIAN
// =============================================

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone Setting
date_default_timezone_set('Asia/Jakarta');

// Database Configuration - SESUAIKAN DENGAN DATABASE ANDA
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root'); // Ganti dengan username MySQL Anda
define('DB_PASS', ''); // Ganti dengan password MySQL Anda
define('DB_NAME', 'guest_system'); // Sesuai nama database Anda
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'BPS Solok Selatan');
define('APP_VERSION', '1.0');
define('APP_URL', 'http://localhost/sig');

// Queue Settings
define('MAX_QUEUE_PER_DAY', 100);
define('AUTO_PROCESS_INTERVAL', 300);

// =============================================
// DATABASE CONNECTION
// =============================================
class Atur{
    const SATKER    ="BPS Solok Selatan";
    const Logo = "";
    
}
class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    private $charset = DB_CHARSET;
    
    private $connection;
    private $error;
    private $stmt;
    
    public function __construct() {
        $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname . ";charset=" . $this->charset;
        
        $options = array(
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        );
        
        try {
            $this->connection = new PDO($dsn, $this->user, $this->pass, $options);
        } catch(PDOException $e) {
            $this->error = $e->getMessage();
            error_log("Database Error: " . $this->error);
            $this->showErrorPage();
        }
    }
    
    public function query($sql) {
        $this->stmt = $this->connection->prepare($sql);
    }
    
    public function bind($param, $value, $type = null) {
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
    }
    
    public function execute() {
        try {
            return $this->stmt->execute();
        } catch(PDOException $e) {
            $this->error = $e->getMessage();
            error_log("Execute Error: " . $this->error);
            return false;
        }
    }
    
    public function resultSet() {
        $this->execute();
        return $this->stmt->fetchAll();
    }
    
    public function single() {
        $this->execute();
        return $this->stmt->fetch();
    }
    
    public function rowCount() {
        return $this->stmt->rowCount();
    }
    
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
    
    private function showErrorPage() {
        die("Database connection failed: " . $this->error);
    }
}

// =============================================
// QUEUE MANAGEMENT CLASS - SESUAI STRUCTURE DATABASE
// =============================================

class QueueManager {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // Tambah antrian baru
    public function addQueue($name, $purpose) {
        try {
            $nomor_antrian = $this->generateQueueNumber();
            
            $sql = "INSERT INTO antrian (nomor_antrian, name, purpose, status, created_at) 
                    VALUES (:nomor_antrian, :name, :purpose, 'waiting', NOW())";
            
            $this->db->query($sql);
            $this->db->bind(':nomor_antrian', $nomor_antrian);
            $this->db->bind(':name', $name);
            $this->db->bind(':purpose', $purpose);
            
            if ($this->db->execute()) {
                return [
                    'success' => true,
                    'nomor_antrian' => $nomor_antrian,
                    'id' => $this->db->lastInsertId()
                ];
            }
            
            return ['success' => false, 'message' => 'Gagal menambahkan antrian'];
            
        } catch (Exception $e) {
            error_log("Add Queue Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    // Generate nomor antrian (A001, A002, dst)
    private function generateQueueNumber() {
        $sql = "SELECT MAX(CAST(SUBSTRING(nomor_antrian, 2) AS UNSIGNED)) as max_number 
                FROM antrian 
                WHERE nomor_antrian LIKE 'A%'";
        
        $this->db->query($sql);
        $result = $this->db->single();
        
        $next_number = ($result['max_number'] ?? 0) + 1;
        return 'A' . str_pad($next_number, 3, '0', STR_PAD_LEFT);
    }
    
    // Ambil semua antrian berdasarkan status
    public function getQueuesByStatus($status = null) {
        try {
            if ($status) {
                $sql = "SELECT * FROM antrian WHERE status = :status ORDER BY created_at ASC";
                $this->db->query($sql);
                $this->db->bind(':status', $status);
            } else {
                $sql = "SELECT * FROM antrian ORDER BY created_at DESC";
                $this->db->query($sql);
            }
            
            return $this->db->resultSet();
            
        } catch (Exception $e) {
            error_log("Get Queues Error: " . $e->getMessage());
            return [];
        }
    }
    
    // Update status antrian
    public function updateQueueStatus($id, $status) {
        try {
            $sql = "UPDATE antrian SET status = :status, updated_at = NOW() WHERE id = :id";
            $this->db->query($sql);
            $this->db->bind(':status', $status);
            $this->db->bind(':id', $id);
            
            return $this->db->execute();
            
        } catch (Exception $e) {
            error_log("Update Queue Error: " . $e->getMessage());
            return false;
        }
    }
    
    // Hapus antrian
    public function deleteQueue($id) {
        try {
            $sql = "DELETE FROM antrian WHERE id = :id";
            $this->db->query($sql);
            $this->db->bind(':id', $id);
            
            return $this->db->execute();
            
        } catch (Exception $e) {
            error_log("Delete Queue Error: " . $e->getMessage());
            return false;
        }
    }
    
    // Ambil statistik antrian
    public function getQueueStats() {
        try {
            $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'waiting' THEN 1 ELSE 0 END) as waiting,
                    SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
                    FROM antrian 
                    WHERE DATE(created_at) = CURDATE()";
            
            $this->db->query($sql);
            return $this->db->single();
            
        } catch (Exception $e) {
            error_log("Get Stats Error: " . $e->getMessage());
            return ['total' => 0, 'waiting' => 0, 'processing' => 0, 'completed' => 0];
        }
    }
    
    // Proses antrian berikutnya - HANYA SATU METHOD INI
    public function processNextQueue() {
        try {
            // Cari antrian tertua yang masih waiting
            $sql = "SELECT id FROM antrian WHERE status = 'waiting' ORDER BY created_at ASC LIMIT 1";
            $this->db->query($sql);
            $nextQueue = $this->db->single();
            
            if ($nextQueue) {
                return $this->updateQueueStatus($nextQueue['id'], 'processing');
            }
            
            return false;
            
        } catch (Exception $e) {
            error_log("Process Next Queue Error: " . $e->getMessage());
            return false;
        }
    }
}

// =============================================
// GUEST MANAGEMENT CLASS - SESUAI STRUCTURE DATABASE
// =============================================

class GuestManager {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // Tambah data tamu
    public function addGuest($data) {
        try {
            $sql = "INSERT INTO guests (name, institution, phone, purpose, visit_date) 
                    VALUES (:name, :institution, :phone, :purpose, NOW())";
            
            $this->db->query($sql);
            $this->db->bind(':name', $data['name']);
            $this->db->bind(':institution', $data['institution']);
            $this->db->bind(':phone', $data['phone']);
            $this->db->bind(':purpose', $data['purpose']);
            
            return $this->db->execute();
            
        } catch (Exception $e) {
            error_log("Add Guest Error: " . $e->getMessage());
            return false;
        }
    }
    
    // Ambil semua data tamu
    public function getAllGuests($limit = 100) {
        try {
            $sql = "SELECT * FROM guests ORDER BY visit_date DESC LIMIT :limit";
            $this->db->query($sql);
            $this->db->bind(':limit', $limit, PDO::PARAM_INT);
            
            return $this->db->resultSet();
            
        } catch (Exception $e) {
            error_log("Get Guests Error: " . $e->getMessage());
            return [];
        }
    }
}

// =============================================
// HELPER FUNCTIONS
// =============================================

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function formatDateTime($datetime, $format = 'd/m/Y H:i:s') {
    return date($format, strtotime($datetime));
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function jsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$csv_url = "https://docs.google.com/spreadsheets/d/1GcQ86DlHvypcLFWnKg9kRQWwROZBfUW-hGWB9RBSaM4/export?format=csv";

$data = file_get_contents($csv_url);
if ($data === false) {
    echo "Gagal mengambil data.";
    exit;
}

$rows = array_map("str_getcsv", explode("\n", $data));

if (empty(end($rows)[0])) {
    array_pop($rows);
}

$jumlah_data = count($rows) - 1;

//echo "$jumlah_data Orang";
// HAPUS METHOD processNextQueue() YANG DUPLIKAT DI BAWAH INI
// JANGAN ADA KODE APAPUN SETELAH TAG PENUTUP PHP
?>
