<?php
// File: classes/PST.php
class PST extends BaseModel {
    
    // ==================== PETUGAS ====================
    public function getAllPetugas() {
        $result = $this->db->query("SELECT * FROM pst_petugas ORDER BY nama ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getPetugasById($id) {
        $stmt = $this->db->prepare("SELECT * FROM pst_petugas WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getPetugasByNip($nip) {
        $stmt = $this->db->prepare("SELECT * FROM pst_petugas WHERE nip = ?");
        $stmt->bind_param("s", $nip);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function createPetugas($data) {
        $stmt = $this->db->prepare("
            INSERT INTO pst_petugas (nip, nama, jabatan, foto, created_at) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([
            $data['nip'],
            $data['nama'],
            $data['jabatan'],
            $data['foto']
        ]);
    }
    
    public function updatePetugas($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE pst_petugas 
            SET nip = ?, nama = ?, jabatan = ?, foto = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['nip'],
            $data['nama'],
            $data['jabatan'],
            $data['foto'],
            $id
        ]);
    }
    
    public function deletePetugas($id) {
        $stmt = $this->db->prepare("DELETE FROM pst_petugas WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    public function updateQrCode($id, $qr_code) {
        $stmt = $this->db->prepare("UPDATE pst_petugas SET qr_code = ? WHERE id = ?");
        $stmt->bind_param("si", $qr_code, $id);
        return $stmt->execute();
    }
    
    // ==================== ABSENSI ====================
    public function absenMasuk($petugas_id) {
        $today = date('Y-m-d');
        $now = date('H:i:s');
        
        // Cek sudah absen hari ini
        $check = $this->db->prepare("SELECT id FROM pst_absensi WHERE petugas_id = ? AND tanggal = ?");
        $check->bind_param("is", $petugas_id, $today);
        $check->execute();
        $result = $check->get_result();
        
        if ($result->num_rows > 0) {
            return false;
        }
        
        $stmt = $this->db->prepare("
            INSERT INTO pst_absensi (petugas_id, tanggal, jam_masuk, status, created_at) 
            VALUES (?, ?, ?, 'hadir', NOW())
        ");
        return $stmt->execute([$petugas_id, $today, $now]);
    }
    
    public function absenKeluar($petugas_id) {
        $today = date('Y-m-d');
        $now = date('H:i:s');
        
        $stmt = $this->db->prepare("
            UPDATE pst_absensi 
            SET jam_keluar = ? 
            WHERE petugas_id = ? AND tanggal = ? AND jam_keluar IS NULL
        ");
        return $stmt->execute([$now, $petugas_id, $today]);
    }
    
    public function getAbsensiHariIni() {
        $today = date('Y-m-d');
        $result = $this->db->query("
            SELECT a.*, p.nama, p.nip, p.jabatan, p.foto 
            FROM pst_absensi a 
            JOIN pst_petugas p ON a.petugas_id = p.id 
            WHERE a.tanggal = '$today'
            ORDER BY a.jam_masuk ASC
        ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getAbsensiByTanggal($tanggal) {
        $result = $this->db->query("
            SELECT a.*, p.nama, p.nip, p.jabatan, p.foto 
            FROM pst_absensi a 
            JOIN pst_petugas p ON a.petugas_id = p.id 
            WHERE a.tanggal = '$tanggal'
            ORDER BY a.jam_masuk ASC
        ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // ==================== LAPORAN HARIAN ====================
    public function saveLaporanHarian($data) {
        // Cek apakah sudah ada laporan untuk tanggal dan petugas
        $check = $this->db->prepare("
            SELECT id FROM pst_laporan_harian 
            WHERE tanggal = ? AND petugas_id = ?
        ");
        $check->bind_param("si", $data['tanggal'], $data['petugas_id']);
        $check->execute();
        $result = $check->get_result();
        
        if ($result->num_rows > 0) {
            $stmt = $this->db->prepare("
                UPDATE pst_laporan_harian 
                SET jumlah_pelayanan = ?, jumlah_keluhan = ?, jumlah_selesai = ?, keterangan = ?
                WHERE tanggal = ? AND petugas_id = ?
            ");
            return $stmt->execute([
                $data['jumlah_pelayanan'],
                $data['jumlah_keluhan'],
                $data['jumlah_selesai'],
                $data['keterangan'],
                $data['tanggal'],
                $data['petugas_id']
            ]);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO pst_laporan_harian (tanggal, petugas_id, jumlah_pelayanan, jumlah_keluhan, jumlah_selesai, keterangan, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            return $stmt->execute([
                $data['tanggal'],
                $data['petugas_id'],
                $data['jumlah_pelayanan'],
                $data['jumlah_keluhan'],
                $data['jumlah_selesai'],
                $data['keterangan']
            ]);
        }
    }
    
    public function getLaporanHarian($tanggal = null) {
        if ($tanggal) {
            $result = $this->db->query("
                SELECT l.*, p.nama, p.nip, p.jabatan 
                FROM pst_laporan_harian l 
                JOIN pst_petugas p ON l.petugas_id = p.id 
                WHERE l.tanggal = '$tanggal'
                ORDER BY p.nama ASC
            ");
        } else {
            $result = $this->db->query("
                SELECT l.*, p.nama, p.nip, p.jabatan 
                FROM pst_laporan_harian l 
                JOIN pst_petugas p ON l.petugas_id = p.id 
                ORDER BY l.tanggal DESC, p.nama ASC
                LIMIT 30
            ");
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // ==================== DOKUMENTASI ====================
    public function saveDokumentasi($data) {
        $stmt = $this->db->prepare("
            INSERT INTO pst_dokumentasi (tanggal, petugas_id, jenis, file_path, keterangan, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([
            $data['tanggal'],
            $data['petugas_id'],
            $data['jenis'],
            $data['file_path'],
            $data['keterangan']
        ]);
    }
    
    public function getDokumentasi($tanggal = null) {
        if ($tanggal) {
            $result = $this->db->query("
                SELECT d.*, p.nama, p.nip 
                FROM pst_dokumentasi d 
                JOIN pst_petugas p ON d.petugas_id = p.id 
                WHERE d.tanggal = '$tanggal'
                ORDER BY d.created_at DESC
            ");
        } else {
            $result = $this->db->query("
                SELECT d.*, p.nama, p.nip 
                FROM pst_dokumentasi d 
                JOIN pst_petugas p ON d.petugas_id = p.id 
                ORDER BY d.tanggal DESC, d.created_at DESC
                LIMIT 50
            ");
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function deleteDokumentasi($id) {
        // Ambil file path dulu
        $stmt = $this->db->prepare("SELECT file_path FROM pst_dokumentasi WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row && file_exists('../' . $row['file_path'])) {
            unlink('../' . $row['file_path']);
        }
        
        $stmt = $this->db->prepare("DELETE FROM pst_dokumentasi WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // ==================== STATISTIK ====================
    public function getStatistikHariIni() {
        $today = date('Y-m-d');
        
        $stats = [
            'total_hadir' => 0,
            'total_belum_hadir' => 0,
            'total_pelayanan' => 0,
            'total_keluhan' => 0
        ];
        
        // Total hadir hari ini
        $result = $this->db->query("SELECT COUNT(*) as total FROM pst_absensi WHERE tanggal = '$today'");
        $stats['total_hadir'] = $result->fetch_assoc()['total'];
        
        // Total petugas
        $result = $this->db->query("SELECT COUNT(*) as total FROM pst_petugas");
        $totalPetugas = $result->fetch_assoc()['total'];
        $stats['total_belum_hadir'] = $totalPetugas - $stats['total_hadir'];
        
        // Total pelayanan
        $result = $this->db->query("SELECT SUM(jumlah_pelayanan) as total FROM pst_laporan_harian WHERE tanggal = '$today'");
        $stats['total_pelayanan'] = $result->fetch_assoc()['total'] ?? 0;
        
        // Total keluhan
        $result = $this->db->query("SELECT SUM(jumlah_keluhan) as total FROM pst_laporan_harian WHERE tanggal = '$today'");
        $stats['total_keluhan'] = $result->fetch_assoc()['total'] ?? 0;
        
        return $stats;
    }
}
?>