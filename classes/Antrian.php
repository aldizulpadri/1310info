<?php
class Antrian extends BaseModel {
    public function __construct() {
        parent::__construct('antrian');
    }
    
    public function create($data) {
        // Generate nomor antrian otomatis
        $lastNumber = $this->getLastNumber();
        $nextNumber = 'A' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        
        $name = $this->db->escape($data['name']);
        $purpose = $this->db->escape($data['purpose']);
        
        $sql = "INSERT INTO {$this->table} (nomor_antrian, name, purpose, status, created_at) 
                VALUES ('$nextNumber', '$name', '$purpose', 'waiting', NOW())";
        
        if ($this->db->query($sql)) {
            return $nextNumber;
        }
        
        return false;
    }
    
    private function getLastNumber() {
        $sql = "SELECT nomor_antrian FROM {$this->table} 
                WHERE nomor_antrian LIKE 'A%' 
                ORDER BY id DESC LIMIT 1";
        $result = $this->db->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $lastNumber = str_replace('A', '', $row['nomor_antrian']);
            return intval($lastNumber);
        }
        
        return 0;
    }
    
    public function getWaiting() {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'waiting' 
                ORDER BY created_at ASC";
        $result = $this->db->query($sql);
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        return $data;
    }
    
    public function getProcessing() {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'processing' 
                ORDER BY updated_at ASC 
                LIMIT 1";
        $result = $this->db->query($sql);
        
        return $result->fetch_assoc();
    }
    
    public function getCompleted($limit = 10) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'completed' 
                ORDER BY updated_at DESC 
                LIMIT $limit";
        $result = $this->db->query($sql);
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        return $data;
    }
    
    public function processNext() {
        // Cari antrian waiting pertama
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = 'waiting' 
                ORDER BY created_at ASC 
                LIMIT 1";
        $result = $this->db->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $antrian = $result->fetch_assoc();
            
            // Update status menjadi processing
            $sqlUpdate = "UPDATE {$this->table} SET 
                         status = 'processing', 
                         updated_at = NOW() 
                         WHERE id = '{$antrian['id']}'";
            
            if ($this->db->query($sqlUpdate)) {
                return $antrian;
            }
        }
        
        return false;
    }
    
    public function complete($id) {
        $id = $this->db->escape($id);
        $sql = "UPDATE {$this->table} SET 
                status = 'completed', 
                updated_at = NOW() 
                WHERE id = '$id'";
        
        return $this->db->query($sql);
    }
    
    public function skip($id) {
        $id = $this->db->escape($id);
        $sql = "UPDATE {$this->table} SET 
                status = 'waiting', 
                updated_at = NOW() 
                WHERE id = '$id'";
        
        return $this->db->query($sql);
    }
    
    public function getStats() {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'waiting' THEN 1 ELSE 0 END) as waiting,
                SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
                FROM {$this->table}";
        $result = $this->db->query($sql);
        
        return $result->fetch_assoc();
    }
    
    public function getTodayStats() {
        $sql = "SELECT 
                COUNT(*) as total_today,
                SUM(CASE WHEN status = 'waiting' THEN 1 ELSE 0 END) as waiting_today,
                SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_today,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_today
                FROM {$this->table} 
                WHERE DATE(created_at) = CURDATE()";
        $result = $this->db->query($sql);
        
        return $result->fetch_assoc();
    }
}
?>