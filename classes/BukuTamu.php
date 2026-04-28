<?php
// File: classes/BukuTamu.php
class BukuTamu extends BaseModel {
    protected $table = 'buku_tamu';
    
    public function __construct($db) {
        parent::__construct($db);
    }
    
    // Ambil semua data
    public function getAll() {
        $result = $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Ambil data by ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Tambah data
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (timestamp, email_address, nama, alamat, pekerjaan, asal_instansi, tujuan_kunjungan, nomor_telp, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([
            $data['timestamp'],
            $data['email_address'],
            $data['nama'],
            $data['alamat'],
            $data['pekerjaan'],
            $data['asal_instansi'],
            $data['tujuan_kunjungan'],
            $data['nomor_telp']
        ]);
    }
    
    // Update data
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET timestamp = ?, email_address = ?, nama = ?, alamat = ?, pekerjaan = ?, asal_instansi = ?, tujuan_kunjungan = ?, nomor_telp = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['timestamp'],
            $data['email_address'],
            $data['nama'],
            $data['alamat'],
            $data['pekerjaan'],
            $data['asal_instansi'],
            $data['tujuan_kunjungan'],
            $data['nomor_telp'],
            $id
        ]);
    }
    
    // Hapus data
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // Cari data
    public function search($keyword) {
        $keyword = "%{$keyword}%";
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE nama LIKE ? OR email_address LIKE ? OR asal_instansi LIKE ? OR tujuan_kunjungan LIKE ?
            ORDER BY created_at DESC
        ");
        $stmt->bind_param("ssss", $keyword, $keyword, $keyword, $keyword);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Statistik per bulan
    public function getStatsByMonth() {
        $result = $this->db->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(*) as total 
            FROM {$this->table} 
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY bulan DESC
        ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>