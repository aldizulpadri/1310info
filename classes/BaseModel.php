<?php
class BaseModel {
    protected $db;
    protected $table;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    // Generic method untuk get all data (MySQLi version)
    public function getAll() {
        $result = $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Generic method untuk get by id
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Generic method untuk delete
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // Generic method untuk create
    public function create($data) {
        $fields = array_keys($data);
        $placeholders = str_repeat('?,', count($fields) - 1) . '?';
        $types = str_repeat('s', count($fields));
        
        $sql = "INSERT INTO {$this->table} (" . implode(',', $fields) . ") VALUES (" . $placeholders . ")";
        $stmt = $this->db->prepare($sql);
        
        $values = array_values($data);
        $stmt->bind_param($types, ...$values);
        
        return $stmt->execute();
    }
    
    // Generic method untuk update
    public function update($id, $data) {
        $fields = [];
        $values = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $values[] = $value;
        }
        $values[] = $id;
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        $types = str_repeat('s', count($data)) . 'i';
        $stmt->bind_param($types, ...$values);
        
        return $stmt->execute();
    }
}
?>