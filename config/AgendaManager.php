<?php
// Agenda Management Class
class AgendaManager {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // Tambah agenda baru
    public function addAgenda($jam, $judul, $lokasi, $tanggal) {
        try {
            $sql = "INSERT INTO agenda (jam, judul, lokasi, tanggal) 
                    VALUES (:jam, :judul, :lokasi, :tanggal)";
            
            $this->db->query($sql);
            $this->db->bind(':jam', $jam);
            $this->db->bind(':judul', $judul);
            $this->db->bind(':lokasi', $lokasi);
            $this->db->bind(':tanggal', $tanggal);
            
            if ($this->db->execute()) {
                return [
                    'success' => true,
                    'message' => 'Agenda berhasil ditambahkan',
                    'id' => $this->db->lastInsertId()
                ];
            }
            
            return ['success' => false, 'message' => 'Gagal menambahkan agenda'];
            
        } catch (Exception $e) {
            error_log("Add Agenda Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem'];
        }
    }
    
    // Ambil agenda hari ini
    public function getTodayAgenda() {
        try {
            $sql = "SELECT * FROM agenda 
                    WHERE tanggal = CURDATE() 
                    ORDER BY jam ASC";
            
            $this->db->query($sql);
            return $this->db->resultSet();
            
        } catch (Exception $e) {
            error_log("Get Today Agenda Error: " . $e->getMessage());
            return [];
        }
    }
    
    // Ambil semua agenda
    public function getAllAgenda($limit = 100) {
        try {
            $sql = "SELECT * FROM agenda 
                    ORDER BY tanggal DESC, jam ASC 
                    LIMIT :limit";
            
            $this->db->query($sql);
            $this->db->bind(':limit', $limit, PDO::PARAM_INT);
            return $this->db->resultSet();
            
        } catch (Exception $e) {
            error_log("Get All Agenda Error: " . $e->getMessage());
            return [];
        }
    }
    
    // Update agenda
    public function updateAgenda($id, $jam, $judul, $lokasi, $tanggal) {
        try {
            $sql = "UPDATE agenda 
                    SET jam = :jam, judul = :judul, lokasi = :lokasi, tanggal = :tanggal 
                    WHERE id = :id";
            
            $this->db->query($sql);
            $this->db->bind(':jam', $jam);
            $this->db->bind(':judul', $judul);
            $this->db->bind(':lokasi', $lokasi);
            $this->db->bind(':tanggal', $tanggal);
            $this->db->bind(':id', $id);
            
            return $this->db->execute();
            
        } catch (Exception $e) {
            error_log("Update Agenda Error: " . $e->getMessage());
            return false;
        }
    }
    
    // Hapus agenda
    public function deleteAgenda($id) {
        try {
            $sql = "DELETE FROM agenda WHERE id = :id";
            $this->db->query($sql);
            $this->db->bind(':id', $id);
            
            return $this->db->execute();
            
        } catch (Exception $e) {
            error_log("Delete Agenda Error: " . $e->getMessage());
            return false;
        }
    }
    
    // Ambil agenda berdasarkan ID
    public function getAgendaById($id) {
        try {
            $sql = "SELECT * FROM agenda WHERE id = :id";
            $this->db->query($sql);
            $this->db->bind(':id', $id);
            
            return $this->db->single();
            
        } catch (Exception $e) {
            error_log("Get Agenda By ID Error: " . $e->getMessage());
            return null;
        }
    }
}
?>