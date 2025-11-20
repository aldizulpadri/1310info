<?php
class BaseModel {
    protected $db;
    protected $table;
    
    public function __construct($table) {
        $this->db = new Database();
        $this->table = $table;
    }
    
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $result = $this->db->query($sql);
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        return $data;
    }
    
    public function getById($id) {
        $id = $this->db->escape($id);
        $sql = "SELECT * FROM {$this->table} WHERE id = '$id'";
        $result = $this->db->query($sql);
        
        return $result->fetch_assoc();
    }
    
    public function delete($id) {
        $id = $this->db->escape($id);
        $sql = "DELETE FROM {$this->table} WHERE id = '$id'";
        
        return $this->db->query($sql);
    }
}
?>