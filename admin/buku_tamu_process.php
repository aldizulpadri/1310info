<?php
// File: admin/buku_tamu_process.php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/BukuTamu.php';

$database = new Database();
$db = $database->getConnection();
$bukuTamu = new BukuTamu($db);

// Handle Delete
if (isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    if ($bukuTamu->delete($id)) {
        echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus data']);
    }
    exit();
}

// Handle Search
if (isset($_POST['search'])) {
    $keyword = $_POST['search'];
    $result = $bukuTamu->search($keyword);
    echo json_encode(['success' => true, 'data' => $result]);
    exit();
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>