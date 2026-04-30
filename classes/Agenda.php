<?php
// File: classes/Agenda.php
class Agenda extends BaseModel {
    protected $table = 'agenda';
    
    public function __construct($db) {
        parent::__construct($db);
    }
    
    // Ambil semua agenda
    public function getAll() {
        $result = $this->db->query("SELECT * FROM {$this->table} ORDER BY event_date DESC, jam ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Ambil agenda berdasarkan ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Ambil agenda hari ini dan besok
    public function getTodayAndTomorrowAgenda() {
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE event_date = ? OR event_date = ? 
            ORDER BY event_date ASC, jam ASC
        ");
        $stmt->bind_param("ss", $today, $tomorrow);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Tambah agenda
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (title, description, event_date, jam, location, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['event_date'],
            $data['jam'],
            $data['location']
        ]);
    }
    
    // Update agenda
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET title = ?, description = ?, event_date = ?, jam = ?, location = ?, updated_at = NOW()
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['event_date'],
            $data['jam'],
            $data['location'],
            $id
        ]);
    }
    
    // Hapus agenda
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>