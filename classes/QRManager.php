<?php
// File: classes/QRManager.php
class QRManager extends BaseModel {
    protected $table = 'qr_codes';
    
    public function __construct($db) {
        parent::__construct($db);
    }
    
    // Generate QR Code baru
    public function generateQRCode($nomor_antrian, $visitor_name, $visitor_phone) {
        $qr_code = $this->generateUniqueCode();
        
        $stmt = $this->db->prepare("
            INSERT INTO qr_codes (qr_code, nomor_antrian, visitor_name, visitor_phone, created_at) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        
        if ($stmt) {
            $stmt->bind_param("ssss", $qr_code, $nomor_antrian, $visitor_name, $visitor_phone);
            if ($stmt->execute()) {
                return $qr_code;
            }
        }
        return false;
    }
    
    // Generate kode unik
    private function generateUniqueCode() {
        return strtoupper(substr(md5(uniqid() . time()), 0, 12));
    }
    
    // Get QR Code by code
    public function getQRByCode($qr_code) {
        $stmt = $this->db->prepare("SELECT * FROM qr_codes WHERE qr_code = ? AND is_used = 0");
        if (!$stmt) return null;
        
        $stmt->bind_param("s", $qr_code);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Mark QR as used
    public function markAsUsed($qr_code) {
        $stmt = $this->db->prepare("UPDATE qr_codes SET is_used = 1, used_at = NOW() WHERE qr_code = ?");
        if (!$stmt) return false;
        
        $stmt->bind_param("s", $qr_code);
        return $stmt->execute();
    }
    
    // Save feedback - Disesuaikan dengan struktur tabel
    public function saveFeedback($data) {
        $sql = "INSERT INTO feedback (qr_code, nomor_antrian, visitor_name, visitor_phone, feedback_type, feedback_text, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            error_log("Save feedback prepare error: " . $this->db->error);
            return false;
        }
        
        // Pastikan semua key ada di array
        $qr_code = $data['qr_code'] ?? '';
        $nomor_antrian = $data['nomor_antrian'] ?? '';
        $visitor_name = $data['visitor_name'] ?? '';
        $visitor_phone = $data['visitor_phone'] ?? '';
        $feedback_type = $data['feedback_type'] ?? 'biasa';
        $feedback_text = $data['feedback_text'] ?? '';
        
        $stmt->bind_param(
            "ssssss",
            $qr_code,
            $nomor_antrian,
            $visitor_name,
            $visitor_phone,
            $feedback_type,
            $feedback_text
        );
        
        $result = $stmt->execute();
        if (!$result) {
            error_log("Save feedback execute error: " . $stmt->error);
        }
        
        return $result;
    }
    
    // Get all sent QR codes
    public function getAllSentQR() {
        $result = $this->db->query("SELECT * FROM qr_codes ORDER BY created_at DESC");
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
    
    // Check if QR already sent
    public function isQRExists($nomor_antrian) {
        $stmt = $this->db->prepare("SELECT id FROM qr_codes WHERE nomor_antrian = ?");
        $stmt->bind_param("s", $nomor_antrian);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
    
    // Get QR by antrian number
    public function getQRByAntrian($nomor_antrian) {
        $stmt = $this->db->prepare("SELECT * FROM qr_codes WHERE nomor_antrian = ?");
        $stmt->bind_param("s", $nomor_antrian);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Delete QR code
    public function deleteQR($id) {
        $stmt = $this->db->prepare("DELETE FROM qr_codes WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // Get all feedback
    public function getAllFeedback() {
        $result = $this->db->query("SELECT * FROM feedback ORDER BY created_at DESC");
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
}
?>