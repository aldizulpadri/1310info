<?php
class Video extends BaseModel {
    public function __construct() {
        parent::__construct('videos');
    }
    
    public function create($data) {
        $title = $this->db->escape($data['title']);
        $url = $this->db->escape($data['url']);
        $description = $this->db->escape($data['description']);
        
        $sql = "INSERT INTO {$this->table} (title, url, description, created_at) 
                VALUES ('$title', '$url', '$description', NOW())";
        
        return $this->db->query($sql);
    }
    
    public function update($id, $data) {
        $title = $this->db->escape($data['title']);
        $url = $this->db->escape($data['url']);
        $description = $this->db->escape($data['description']);
        
        $sql = "UPDATE {$this->table} SET 
                title = '$title',
                url = '$url',
                description = '$description',
                updated_at = NOW()
                WHERE id = '$id'";
        
        return $this->db->query($sql);
    }
}
?>