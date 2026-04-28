<?php
// File: admin/get_stats.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

header('Content-Type: application/json');

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Agenda.php';
require_once '../classes/Gallery.php';
require_once '../classes/Video.php';
require_once '../classes/Settings.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

$agenda = new Agenda($db);
$gallery = new Gallery($db);
$video = new Video($db);
$settings = new Settings($db);

// Get total agenda
$result = $db->query("SELECT COUNT(*) as total FROM agenda");
$total_agenda = $result->fetch_assoc()['total'] ?? 0;

// Get total gallery
$result = $db->query("SELECT COUNT(*) as total FROM gallery");
$total_gallery = $result->fetch_assoc()['total'] ?? 0;

// Get total video
$result = $db->query("SELECT COUNT(*) as total FROM videos");
$total_video = $result->fetch_assoc()['total'] ?? 0;

// Get total tamu from CSV
$csv_url = $settings->get('csv_url');
$total_tamu = 0;

if ($csv_url) {
    $data = @file_get_contents($csv_url);
    if ($data !== false) {
        $rows = array_map("str_getcsv", explode("\n", $data));
        if (!empty($rows) && empty(end($rows)[0])) {
            array_pop($rows);
        }
        $total_tamu = max(0, count($rows) - 1);
    }
}

echo json_encode([
    'total_agenda' => $total_agenda,
    'total_gallery' => $total_gallery,
    'total_video' => $total_video,
    'total_tamu' => $total_tamu
]);
?>  