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
require_once '../classes/Gallery.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        sendJsonResponse(false, 'Koneksi database gagal');
    }
    
    $gallery = new Gallery($db);
    
    // Handle DELETE
    if (isset($_POST['delete_id'])) {
        $delete_id = intval($_POST['delete_id']);
        
        $item = $gallery->getById($delete_id);
        if ($item && !empty($item['image_path'])) {
            $file_path = '../' . $item['image_path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        if ($delete_id > 0 && $gallery->delete($delete_id)) {
            sendJsonResponse(true, 'Gallery berhasil dihapus');
        } else {
            sendJsonResponse(false, 'Gagal menghapus gallery');
        }
    }
    
    // Handle UPDATE or CREATE
    if (!isset($_POST['title'])) {
        sendJsonResponse(false, 'Judul gallery wajib diisi');
    }
    
    $data = [
        'title' => htmlspecialchars(trim($_POST['title'])),
        'description' => isset($_POST['description']) ? htmlspecialchars(trim($_POST['description'])) : ''
    ];
    
    $image_path = null;
    $is_update = isset($_POST['id']) && !empty($_POST['id']);
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/gallery/';
        
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file = $_FILES['image'];
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($file_extension, $allowed_extensions)) {
            sendJsonResponse(false, 'Format file tidak didukung. Gunakan: JPG, JPEG, PNG, GIF');
        }
        
        if ($file['size'] > 5 * 1024 * 1024) {
            sendJsonResponse(false, 'Ukuran file terlalu besar. Maksimal 5MB');
        }
        
        $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;
        
        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            $image_path = 'uploads/gallery/' . $new_filename;
            
            if ($is_update && isset($_POST['old_image']) && !empty($_POST['old_image'])) {
                $old_file = '../' . $_POST['old_image'];
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }
        } else {
            sendJsonResponse(false, 'Gagal mengupload file');
        }
    } elseif ($is_update && isset($_POST['old_image']) && !empty($_POST['old_image'])) {
        $image_path = $_POST['old_image'];
    } elseif (!$is_update) {
        sendJsonResponse(false, 'Silakan pilih file gambar');
    }
    
    $data['image_path'] = $image_path;
    
    if ($is_update) {
        $id = intval($_POST['id']);
        if ($id <= 0) {
            sendJsonResponse(false, 'ID tidak valid');
        }
        
        $result = $gallery->update($id, $data);
        if ($result) {
            sendJsonResponse(true, 'Gallery berhasil diupdate');
        } else {
            sendJsonResponse(false, 'Gagal mengupdate gallery');
        }
    } else {
        $result = $gallery->create($data);
        if ($result) {
            sendJsonResponse(true, 'Gallery berhasil ditambahkan');
        } else {
            sendJsonResponse(false, 'Gagal menambahkan gallery');
        }
    }
    
} catch (Exception $e) {
    error_log("Gallery Process Error: " . $e->getMessage());
    sendJsonResponse(false, 'Terjadi kesalahan: ' . $e->getMessage());
}
?>