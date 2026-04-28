<?php
// File: api/get_queue.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/config.php';
require_once '../classes/Database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// Ambil antrian berdasarkan status
$waiting = [];
$processing = [];
$completed = [];

// Waiting
$result = $db->query("SELECT id, nomor_antrian, name, purpose, created_at FROM antrian WHERE status = 'waiting' ORDER BY created_at ASC");
while ($row = $result->fetch_assoc()) {
    $waiting[] = $row;
}

// Processing
$result = $db->query("SELECT id, nomor_antrian, name, purpose, created_at FROM antrian WHERE status = 'processing' ORDER BY created_at ASC");
while ($row = $result->fetch_assoc()) {
    $processing[] = $row;
}

// Completed (last 5)
$result = $db->query("SELECT id, nomor_antrian, name, purpose, created_at FROM antrian WHERE status = 'completed' ORDER BY created_at DESC LIMIT 5");
while ($row = $result->fetch_assoc()) {
    $completed[] = $row;
}

echo json_encode([
    'waiting' => $waiting,
    'processing' => $processing,
    'completed' => $completed
]);
?>