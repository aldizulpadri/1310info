<?php
class Agenda extends BaseModel {
    public function __construct() {
        parent::__construct('agenda');
    }
    
    public function create($data) {
        $title = $this->db->escape($data['title']);
        $description = $this->db->escape($data['description']);
        $event_date = $this->db->escape($data['event_date']);
        $location = $this->db->escape($data['location']);
        
        $sql = "INSERT INTO {$this->table} (title, description, event_date, location, created_at) 
                VALUES ('$title', '$description', '$event_date', '$location', NOW())";
        
        return $this->db->query($sql);
    }
    
    public function update($id, $data) {
        $title = $this->db->escape($data['title']);
        $description = $this->db->escape($data['description']);
        $event_date = $this->db->escape($data['event_date']);
        $location = $this->db->escape($data['location']);
        
        $sql = "UPDATE {$this->table} SET 
                title = '$title',
                description = '$description',
                event_date = '$event_date',
                location = '$location',
                updated_at = NOW()
                WHERE id = '$id'";
        
        return $this->db->query($sql);
    }
    
    public function getUpcomingEvents($limit = 5) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE event_date >= CURDATE() 
                ORDER BY event_date ASC 
                LIMIT $limit";
        $result = $this->db->query($sql);
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        return $data;
    }
}
?>