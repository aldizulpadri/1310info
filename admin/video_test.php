<?php
// video_test.php - untuk testing koneksi dan fungsi
session_start();

header('Content-Type: text/html');

echo "<h2>Video System Test</h2>";

// Cek session
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<p style='color:red'>Session tidak aktif. Silakan login ke admin terlebih dahulu.</p>";
} else {
    echo "<p style='color:green'>✓ Session aktif</p>";
}

// Cek koneksi database
require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Video.php';

$database = new Database();
$db = $database->getConnection();

if ($db) {
    echo "<p style='color:green'>✓ Koneksi database berhasil</p>";
    
    $video = new Video($db);
    
    // Test get videos
    $videos = $video->getAll();
    echo "<p>Total videos: " . count($videos) . "</p>";
    
    // Test get active video
    $activeVideo = $video->getActiveVideo();
    if ($activeVideo) {
        echo "<p style='color:green'>✓ Active video found: " . htmlspecialchars($activeVideo['title']) . "</p>";
    } else {
        echo "<p style='color:orange'>! No active video set</p>";
    }
} else {
    echo "<p style='color:red'>✗ Koneksi database gagal</p>";
}

echo "<hr>";
echo "<p><a href='video_ajax.php'>Kembali ke Video Manager</a></p>";
?>