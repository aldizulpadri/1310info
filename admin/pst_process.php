<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/PST.php';

$database = new Database();
$db = $database->getConnection();
$pst = new PST($db);

// Get petugas by ID
if (isset($_POST['get_petugas'])) {
    $petugas = $pst->getPetugasById($_POST['get_petugas']);
    echo json_encode($petugas);
    exit();
}

// Absen dengan NIP dari QR Code
if (isset($_POST['absen_dengan_nip'])) {
    $nip = $_POST['absen_dengan_nip'];
    $petugas = $pst->getPetugasByNip($nip);
    if (!$petugas) {
        echo json_encode(['success' => false, 'message' => 'Petugas tidak ditemukan']);
        exit();
    }
    
    if ($pst->absenMasuk($petugas['id'])) {
        echo json_encode(['success' => true, 'message' => 'Absen masuk berhasil untuk ' . $petugas['nama']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Anda sudah absen hari ini']);
    }
    exit();
}

// Absen masuk manual
if (isset($_POST['absen_masuk'])) {
    if ($pst->absenMasuk($_POST['absen_masuk'])) {
        echo json_encode(['success' => true, 'message' => 'Absen masuk berhasil']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal absen atau sudah absen']);
    }
    exit();
}

// Absen keluar manual
if (isset($_POST['absen_keluar'])) {
    if ($pst->absenKeluar($_POST['absen_keluar'])) {
        echo json_encode(['success' => true, 'message' => 'Absen keluar berhasil']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal absen keluar']);
    }
    exit();
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>