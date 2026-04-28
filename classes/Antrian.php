<?php
class Antrian extends BaseModel {
    protected $table = 'antrian';
    
    public function __construct($db) {
        parent::__construct($db);
    }
    
    public function getAll() {
        $result = $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>