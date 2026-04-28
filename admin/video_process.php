<?php
// Hapus semua output buffer yang mungkin ada
ob_clean();
ob_start();

session_start();

function sendJsonResponse($success, $message) {
    // Bersihkan output buffer
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message]);
    exit();
}

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    sendJsonResponse(false, 'Session expired, silakan login kembali');
}

// Error handling untuk koneksi database
try {
    require_once '../config/config.php';
    require_once '../classes/Database.php';
    require_once '../classes/BaseModel.php';
    require_once '../classes/Video.php';
} catch (Exception $e) {
    sendJsonResponse(false, 'Error loading files: ' . $e->getMessage());
}

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    sendJsonResponse(false, 'Koneksi database gagal');
}

$video = new Video($db);

// Handle Set Active
if (isset($_POST['set_active_id'])) {
    $id = intval($_POST['set_active_id']);
    if ($id <= 0) {
        sendJsonResponse(false, 'ID video tidak valid');
    }
    
    if ($video->setActive($id)) {
        sendJsonResponse(true, 'Video berhasil dijadikan utama');
    } else {
        sendJsonResponse(false, 'Gagal set video utama');
    }
}

// Handle Delete
if (isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    if ($id <= 0) {
        sendJsonResponse(false, 'ID video tidak valid');
    }
    
    if ($video->delete($id)) {
        sendJsonResponse(true, 'Video berhasil dihapus');
    } else {
        sendJsonResponse(false, 'Gagal menghapus video');
    }
}

// Handle Create or Update
if (!isset($_POST['title']) || !isset($_POST['video_url'])) {
    sendJsonResponse(false, 'Data tidak lengkap');
}

$title = trim($_POST['title']);
$video_url = trim($_POST['video_url']);

// Validasi input
if (empty($title)) {
    sendJsonResponse(false, 'Judul video harus diisi');
}

if (empty($video_url)) {
    sendJsonResponse(false, 'URL video harus diisi');
}

// Validasi URL
if (!filter_var($video_url, FILTER_VALIDATE_URL)) {
    sendJsonResponse(false, 'URL video tidak valid');
}

$data = [
    'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
    'description' => isset($_POST['description']) ? htmlspecialchars(trim($_POST['description']), ENT_QUOTES, 'UTF-8') : '',
    'video_url' => $video_url
];

if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = intval($_POST['id']);
    if ($id <= 0) {
        sendJsonResponse(false, 'ID video tidak valid');
    }
    
    if ($video->update($id, $data)) {
        sendJsonResponse(true, 'Video berhasil diupdate');
    } else {
        sendJsonResponse(false, 'Gagal mengupdate video. Pastikan URL valid dan didukung.');
    }
} else {
    if ($video->create($data)) {
        sendJsonResponse(true, 'Video berhasil ditambahkan');
    } else {
        sendJsonResponse(false, 'Gagal menambahkan video. Pastikan URL valid dan didukung.');
    }
}
?>