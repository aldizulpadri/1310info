<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
session_start();

function sendJsonResponse($success, $message, $data = null) {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    sendJsonResponse(false, 'Session expired. Silakan login kembali.');
}

require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Agenda.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        sendJsonResponse(false, 'Koneksi database gagal');
    }
    
    $agenda = new Agenda($db);
    
    // Handle DELETE
    if (isset($_POST['delete_id'])) {
        $delete_id = intval($_POST['delete_id']);
        
        if ($delete_id > 0 && $agenda->delete($delete_id)) {
            sendJsonResponse(true, 'Agenda berhasil dihapus');
        } else {
            sendJsonResponse(false, 'Gagal menghapus agenda');
        }
    }
    
    // Handle UPDATE or CREATE
    if (!isset($_POST['title']) || !isset($_POST['description']) || !isset($_POST['event_date']) || !isset($_POST['location'])) {
        sendJsonResponse(false, 'Data tidak lengkap. Semua field wajib diisi');
    }
    
    $data = [
        'title' => htmlspecialchars(trim($_POST['title'])),
        'description' => htmlspecialchars(trim($_POST['description'])),
        'event_date' => $_POST['event_date'],
        'location' => htmlspecialchars(trim($_POST['location'])),
        'jam' => isset($_POST['jam']) && !empty($_POST['jam']) ? $_POST['jam'] : null
    ];
    
    $is_update = isset($_POST['id']) && !empty($_POST['id']);
    
    if ($is_update) {
        $id = intval($_POST['id']);
        if ($id <= 0) {
            sendJsonResponse(false, 'ID tidak valid');
        }
        
        $result = $agenda->update($id, $data);
        if ($result) {
            sendJsonResponse(true, 'Agenda berhasil diupdate');
        } else {
            sendJsonResponse(false, 'Gagal mengupdate agenda');
        }
    } else {
        $result = $agenda->create($data);
        if ($result) {
            sendJsonResponse(true, 'Agenda berhasil ditambahkan');
        } else {
            sendJsonResponse(false, 'Gagal menambahkan agenda');
        }
    }
    
} catch (Exception $e) {
    error_log("Agenda Process Error: " . $e->getMessage());
    sendJsonResponse(false, 'Terjadi kesalahan: ' . $e->getMessage());
}
?>