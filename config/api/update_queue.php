<?php
// File: api/update_queue.php
session_start();
header('Content-Type: application/json');

require_once '../config/config.php';
require_once '../classes/Database.php';

// Hanya admin yang bisa akses
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';
$id = intval($data['id'] ?? 0);

switch ($action) {
    case 'process':
        $stmt = $db->prepare("UPDATE antrian SET status = 'processing', updated_at = NOW() WHERE id = ? AND status = 'waiting'");
        $stmt->bind_param("i", $id);
        break;
    case 'complete':
        $stmt = $db->prepare("UPDATE antrian SET status = 'completed', updated_at = NOW() WHERE id = ? AND status = 'processing'");
        $stmt->bind_param("i", $id);
        break;
    case 'reset':
        $stmt = $db->prepare("UPDATE antrian SET status = 'waiting', updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("i", $id);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        exit();
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Status berhasil diupdate']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal update status']);
}
?>