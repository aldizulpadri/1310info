<?php
// File: admin/agenda_process.php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Agenda.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal']);
    exit();
}

$agenda = new Agenda($db);

// Handle Delete
if (isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    if ($agenda->delete($id)) {
        echo json_encode(['success' => true, 'message' => 'Agenda berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus agenda']);
    }
    exit();
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>