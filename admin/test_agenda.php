<?php
// File: admin/test_agenda.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Perbaiki path dengan menambahkan ../
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Agenda.php';

echo "<h2>Testing Agenda Class</h2>";

// Koneksi database
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("<p style='color:red'>Database connection failed!</p>");
}
echo "<p style='color:green'>✓ Database connected</p>";

// Test Agenda
$agenda = new Agenda($db);
echo "<p style='color:green'>✓ Agenda class instantiated</p>";

// Test getTodayAgenda
echo "<h3>Today's Agenda:</h3>";
$todayAgenda = $agenda->getTodayAgenda();

if (empty($todayAgenda)) {
    echo "<p>Tidak ada agenda untuk hari ini</p>";
} else {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Title</th><th>Jam</th><th>Location</th></tr>";
    foreach ($todayAgenda as $item) {
        echo "<tr>";
        echo "<td>" . ($item['id'] ?? '-') . "</td>";
        echo "<td>" . htmlspecialchars($item['title'] ?? '-') . "</td>";
        echo "<td>" . ($item['jam'] ?? '-') . "</td>";
        echo "<td>" . htmlspecialchars($item['location'] ?? '-') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<h3>Test Complete!</h3>";
?>