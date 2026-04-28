<?php
// File: admin/save_qr_code.php
session_start();
header('Content-Type: application/json');

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

$nomor_antrian = $data['nomor_antrian'] ?? '';
$visitor_name = $data['visitor_name'] ?? '';
$visitor_phone = $data['visitor_phone'] ?? '';

if (empty($nomor_antrian) || empty($visitor_name)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit();
}

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal']);
    exit();
}

// Cek apakah sudah ada
$check = $db->prepare("SELECT id FROM qr_codes WHERE nomor_antrian = ?");
$check->bind_param("s", $nomor_antrian);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'QR Code already exists']);
    exit();
}

// Simpan ke database
$stmt = $db->prepare("INSERT INTO qr_codes (qr_code, nomor_antrian, visitor_name, visitor_phone, is_used, created_at) VALUES (?, ?, ?, ?, 0, NOW())");
$qr_code = $nomor_antrian;
$stmt->bind_param("ssss", $qr_code, $nomor_antrian, $visitor_name, $visitor_phone);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'QR Code saved successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save QR Code: ' . $db->error]);
}
?>