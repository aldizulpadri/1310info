<?php
// File: admin/admin_process.php
ob_clean();
ob_start();

session_start();

function sendJsonResponse($success, $message) {
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message]);
    exit();
}

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    sendJsonResponse(false, 'Session expired, silakan login kembali');
}

// Cek role super admin
if ($_SESSION['admin_role'] !== 'super_admin') {
    sendJsonResponse(false, 'Anda tidak memiliki akses untuk mengelola admin');
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Admin.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    sendJsonResponse(false, 'Koneksi database gagal');
}

$adminModel = new Admin($db);

// Handle Delete
if (isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    if ($id <= 0) {
        sendJsonResponse(false, 'ID admin tidak valid');
    }
    
    // Cek apakah menghapus diri sendiri
    if ($id == $_SESSION['admin_id']) {
        sendJsonResponse(false, 'Anda tidak dapat menghapus akun sendiri');
    }
    
    if ($adminModel->delete($id)) {
        sendJsonResponse(true, 'Admin berhasil dihapus');
    } else {
        sendJsonResponse(false, 'Gagal menghapus admin. Pastikan tidak menghapus super admin terakhir');
    }
}

// Handle Create or Update
if (!isset($_POST['username']) || !isset($_POST['full_name'])) {
    sendJsonResponse(false, 'Data tidak lengkap');
}

$username = trim($_POST['username']);
$full_name = trim($_POST['full_name']);
$email = !empty($_POST['email']) ? trim($_POST['email']) : null;
$role = $_POST['role'];
$is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;

// Validasi input
if (empty($username)) {
    sendJsonResponse(false, 'Username harus diisi');
}

if (empty($full_name)) {
    sendJsonResponse(false, 'Nama lengkap harus diisi');
}

if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendJsonResponse(false, 'Format email tidak valid');
}

$data = [
    'username' => $username,
    'full_name' => htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'),
    'email' => $email,
    'role' => $role,
    'is_active' => $is_active
];

// Handle password
if (!empty($_POST['password'])) {
    $password = $_POST['password'];
    if (strlen($password) < 6) {
        sendJsonResponse(false, 'Password minimal 6 karakter');
    }
    $data['password'] = $password;
}

if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = intval($_POST['id']);
    if ($id <= 0) {
        sendJsonResponse(false, 'ID admin tidak valid');
    }
    
    // Cek username duplikat
    if ($adminModel->usernameExists($username, $id)) {
        sendJsonResponse(false, 'Username sudah digunakan');
    }
    
    // Cek email duplikat
    if ($email && $adminModel->emailExists($email, $id)) {
        sendJsonResponse(false, 'Email sudah digunakan');
    }
    
    if ($adminModel->update($id, $data)) {
        sendJsonResponse(true, 'Admin berhasil diupdate');
    } else {
        sendJsonResponse(false, 'Gagal mengupdate admin');
    }
} else {
    // Create new
    if (empty($data['password'])) {
        sendJsonResponse(false, 'Password harus diisi untuk admin baru');
    }
    
    // Cek username duplikat
    if ($adminModel->usernameExists($username)) {
        sendJsonResponse(false, 'Username sudah digunakan');
    }
    
    // Cek email duplikat
    if ($email && $adminModel->emailExists($email)) {
        sendJsonResponse(false, 'Email sudah digunakan');
    }
    
    if ($adminModel->create($data)) {
        sendJsonResponse(true, 'Admin berhasil ditambahkan');
    } else {
        sendJsonResponse(false, 'Gagal menambahkan admin');
    }
}
?>  