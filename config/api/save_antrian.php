<?php
// File: api/save_antrian.php
session_start();
header('Content-Type: application/json');

require_once '../config/config.php';
require_once '../classes/Database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit();
}

$name = trim($data['name'] ?? '');
$purpose = trim($data['purpose'] ?? '');

if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Nama harus diisi']);
    exit();
}

// Generate nomor antrian
$today = date('Ymd');
$stmt = $db->prepare("SELECT COUNT(*) as total FROM antrian WHERE DATE(created_at) = CURDATE()");
$stmt->execute();
$result = $stmt->get_result();
$count = $result->fetch_assoc()['total'];
$nomor_antrian = $today . str_pad($count + 1, 3, '0', STR_PAD_LEFT);

// Simpan ke database
$stmt = $db->prepare("INSERT INTO antrian (nomor_antrian, name, purpose, status, created_at) VALUES (?, ?, ?, 'waiting', NOW())");
$stmt->bind_param("sss", $nomor_antrian, $name, $purpose);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Antrian berhasil ditambahkan',
        'nomor_antrian' => $nomor_antrian,
        'name' => $name
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan antrian']);
}
?>