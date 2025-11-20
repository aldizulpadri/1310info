<?php
class Gallery extends BaseModel {
    public function __construct() {
        parent::__construct('gallery');
    }
    
    public function create($data) {
        $title = $this->db->escape($data['title']);
        $image_path = $this->db->escape($data['image_path']);
        $description = $this->db->escape($data['description']);
        
        $sql = "INSERT INTO {$this->table} (title, image_path, description, created_at) 
                VALUES ('$title', '$image_path', '$description', NOW())";
        
        return $this->db->query($sql);
    }
    
    public function update($id, $data) {
        $title = $this->db->escape($data['title']);
        $description = $this->db->escape($data['description']);
        
        $sql = "UPDATE {$this->table} SET 
                title = '$title',
                description = '$description',
                updated_at = NOW()";
        
        if (isset($data['image_path']) && !empty($data['image_path'])) {
            $image_path = $this->db->escape($data['image_path']);
            $sql .= ", image_path = '$image_path'";
        }
        
        $sql .= " WHERE id = '$id'";
        
        return $this->db->query($sql);
    }
}
?>