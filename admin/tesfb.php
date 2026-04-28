<?php
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/QRManager.php';

echo "<h2>Test Check QR Code</h2>";

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("Koneksi database gagal");
}

$qrManager = new QRManager($db);

// Test QR Code valid
$qr_code_valid = 'TEST123456';
echo "<h3>Check QR Code: $qr_code_valid</h3>";
$result = $qrManager->getQRByCode($qr_code_valid);

if ($result) {
    echo "<p style='color:green'>✓ QR Code valid!</p>";
    echo "<pre>";
    print_r($result);
    echo "</pre>";
} else {
    echo "<p style='color:red'>✗ QR Code tidak valid atau sudah digunakan</p>";
}

// Tampilkan semua QR Code
echo "<h3>Semua QR Code di Database:</h3>";
$allQR = $db->query("SELECT * FROM qr_codes");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>QR Code</th><th>Nomor Antrian</th><th>Nama</th><th>is_used</th><th>created_at</th></tr>";
while ($row = $allQR->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['qr_code'] . "</td>";
    echo "<td>" . $row['nomor_antrian'] . "</td>";
    echo "<td>" . $row['visitor_name'] . "</td>";
    echo "<td>" . ($row['is_used'] ? 'Sudah digunakan' : 'Belum digunakan') . "</td>";
    echo "<td>" . $row['created_at'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>