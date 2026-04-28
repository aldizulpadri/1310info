<?php
// File: admin/send_qr_process.php
ob_clean();
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Session expired']);
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/QRManager.php';
require_once '../classes/Settings.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal']);
    exit();
}

$qrManager = new QRManager($db);
$settings = new Settings($db);
$baseUrl = $settings->get('base_url') ?? 'http://localhost/1310info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_antrian = $_POST['nomor_antrian'];
    $visitor_name = $_POST['visitor_name'];
    $visitor_phone = $_POST['visitor_phone'];
    
    // Validasi nomor telepon
    $phone_clean = preg_replace('/[^0-9]/', '', $visitor_phone);
    if (empty($phone_clean)) {
        echo json_encode(['success' => false, 'message' => 'Nomor telepon tidak valid']);
        exit();
    }
    
    // Format nomor untuk WhatsApp
    if (substr($phone_clean, 0, 1) === '0') {
        $phone_clean = '62' . substr($phone_clean, 1);
    }
    
    // Generate QR Code
    $qr_data = [
        'nomor_antrian' => $nomor_antrian,
        'visitor_name' => $visitor_name,
        'visitor_phone' => $visitor_phone
    ];
    
    $qr_code = $qrManager->saveQRData($qr_data);
    
    if ($qr_code) {
        $feedback_url = $baseUrl . "/feedback.php?qr=" . $qr_code;
        
        // Pesan WhatsApp (tanpa encode berlebihan)
        $message = "BPS Kabupaten Solok Selatan\n\n";
        $message .= "Halo " . $visitor_name . ",\n\n";
        $message .= "Terima kasih telah berkunjung ke PST kami.\n\n";
        $message .= "Mohon bantuannya untuk memberikan feedback dengan klik link berikut:\n\n";
        $message .= $feedback_url . "\n\n";
        $message .= "Kode QR: " . $qr_code . "\n\n";
        $message .= "Terima kasih atas partisipasi Anda.\n\n";
        $message .= "- Pesan ini dikirim otomatis oleh sistem BPS -";
        
        // URL WhatsApp
        $whatsapp_url = "https://wa.me/" . $phone_clean . "?text=" . urlencode($message);
        
        // Mark as sent
        $qrManager->markAsSent($nomor_antrian, $qr_code);
        
        echo json_encode([
            'success' => true, 
            'message' => 'QR Code berhasil dibuat', 
            'qr_code' => $qr_code,
            'whatsapp_url' => $whatsapp_url,
            'phone' => $phone_clean
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal membuat QR Code']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>