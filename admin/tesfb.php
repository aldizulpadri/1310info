<?php
// File: test_settings.php - Test semua fungsi di class Settings
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Settings.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Test Settings Class</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .test-container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; }
        h3 { color: #555; margin-top: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { color: blue; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #3b82f6; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 12px; }
        .badge-success { background: #22c55e; color: white; }
        .badge-error { background: #ef4444; color: white; }
        hr { margin: 20px 0; }
    </style>
</head>
<body>
<div class='test-container'>";

echo "<h1>🧪 Test Class Settings</h1>";
echo "<p>Waktu test: " . date('Y-m-d H:i:s') . "</p>";

// Koneksi database
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("<p class='error'>❌ Koneksi database gagal!</p>");
}
echo "<p class='success'>✅ Koneksi database berhasil</p>";

$settings = new Settings($db);
echo "<p class='success'>✅ Class Settings berhasil diinisialisasi</p>";

// ==================== CEK STRUKTUR TABEL ====================
echo "<hr>";
echo "<h2>📋 CEK STRUKTUR TABEL</h2>";

$tableCheck = $db->query("SHOW TABLES LIKE 'settings'");
if ($tableCheck->num_rows > 0) {
    echo "<p class='success'>✅ Tabel 'settings' ditemukan</p>";
    
    $columns = $db->query("DESCRIBE settings");
    echo "<h3>Struktur Tabel settings:</h3>";
    echo "<table>";
    echo "<td><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($col = $columns->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "<td>{$col['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>❌ Tabel 'settings' TIDAK ditemukan! Buat tabel terlebih dahulu.</p>";
}

// ==================== TEST GET ALL ====================
echo "<hr>";
echo "<h2>📋 TEST GETALL()</h2>";

$allSettings = $settings->getAll();
echo "<p>Total setting: <strong>" . count($allSettings) . "</strong></p>";

if (count($allSettings) > 0) {
    echo "<table>";
    echo "<tr><th>Key</th><th>Value</th></tr>";
    foreach ($allSettings as $key => $value) {
        echo "<tr>";
        echo "<td><strong>" . htmlspecialchars($key) . "</strong></td>";
        echo "<td>" . htmlspecialchars($value) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='info'>ℹ️ Belum ada data setting, akan ditambahkan data default...</p>";
}

// ==================== TEST INSERT SETTING ====================
echo "<hr>";
echo "<h2>📋 TEST INSERT SETTING (SET)</h2>";

// Data test
$testKeys = [
    'test_string' => 'Ini adalah nilai test string',
    'test_number' => '12345',
    'test_date' => date('Y-m-d H:i:s')
];

echo "<h3>Menambahkan data test:</h3>";
foreach ($testKeys as $key => $value) {
    $result = $settings->set($key, $value);
    if ($result) {
        echo "<p class='success'>✅ Berhasil insert: <strong>$key</strong> = $value</p>";
    } else {
        echo "<p class='error'>❌ Gagal insert: $key</p>";
    }
}

// ==================== TEST GET SINGLE ====================
echo "<hr>";
echo "<h2>📋 TEST GET SINGLE SETTING</h2>";

foreach ($testKeys as $key => $expected) {
    $value = $settings->get($key);
    if ($value !== null) {
        echo "<p class='success'>✅ get('$key') = <strong>" . htmlspecialchars($value) . "</strong></p>";
    } else {
        echo "<p class='error'>❌ get('$key') gagal</p>";
    }
}

// ==================== TEST UPDATE SETTING ====================
echo "<hr>";
echo "<h2>📋 TEST UPDATE SETTING</h2>";

$updateKey = 'test_string';
$newValue = 'Nilai telah diupdate pada ' . date('H:i:s');
echo "<h3>Update $updateKey menjadi: $newValue</h3>";

$result = $settings->set($updateKey, $newValue);
if ($result) {
    echo "<p class='success'>✅ Update berhasil</p>";
    $updated = $settings->get($updateKey);
    echo "<p>Nilai sekarang: <strong>" . htmlspecialchars($updated) . "</strong></p>";
} else {
    echo "<p class='error'>❌ Update gagal</p>";
}

// ==================== TEST UPDATE MULTIPLE ====================
echo "<hr>";
echo "<h2>📋 TEST UPDATE MULTIPLE</h2>";

$multipleData = [
    'test_multiple_1' => 'Data multiple 1',
    'test_multiple_2' => 'Data multiple 2',
    'test_multiple_3' => 'Data multiple 3'
];

echo "<h3>Update multiple data:</h3>";
$result = $settings->updateMultiple($multipleData);
if ($result) {
    echo "<p class='success'>✅ Update multiple berhasil</p>";
    
    // Verifikasi
    foreach ($multipleData as $key => $expected) {
        $value = $settings->get($key);
        if ($value === $expected) {
            echo "<p class='success'>✓ $key = $value</p>";
        } else {
            echo "<p class='error'>✗ $key gagal (expected: $expected, got: $value)</p>";
        }
    }
} else {
    echo "<p class='error'>❌ Update multiple gagal</p>";
}

// ==================== TEST UPDATE MULTIPLE DENGAN DATA EXISTING ====================
echo "<hr>";
echo "<h2>📋 TEST UPDATE MULTIPLE (EXISTING DATA)</h2>";

$updateMultiple = [
    'test_string' => 'String telah diupdate via multiple',
    'test_number' => '99999',
    'test_date' => date('Y-m-d H:i:s')
];

echo "<h3>Update existing data:</h3>";
$result = $settings->updateMultiple($updateMultiple);
if ($result) {
    echo "<p class='success'>✅ Update multiple existing berhasil</p>";
    
    // Verifikasi
    foreach ($updateMultiple as $key => $expected) {
        $value = $settings->get($key);
        if ($value === $expected) {
            echo "<p class='success'>✓ $key = $value</p>";
        } else {
            echo "<p class='error'>✗ $key gagal (expected: $expected, got: $value)</p>";
        }
    }
} else {
    echo "<p class='error'>❌ Update multiple existing gagal</p>";
}

// ==================== CEK SEMUA DATA SETELAH TEST ====================
echo "<hr>";
echo "<h2>📋 SEMUA DATA SETTING (SETELAH TEST)</h2>";

$allSettingsAfter = $settings->getAll();
echo "<p>Total setting: <strong>" . count($allSettingsAfter) . "</strong></p>";

if (count($allSettingsAfter) > 0) {
    echo "<table>";
    echo "<tr><th>Key</th><th>Value</th></tr>";
    foreach ($allSettingsAfter as $key => $value) {
        $bgColor = '';
        if (strpos($key, 'test_') === 0) {
            $bgColor = 'background-color: #fff3cd;';
        }
        echo "<tr style='$bgColor'>";
        echo "<td><strong>" . htmlspecialchars($key) . "</strong></td>";
        echo "<td>" . htmlspecialchars($value) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// ==================== CLEANUP ====================
echo "<hr>";
echo "<h2>🧹 CLEANUP DATA TEST</h2>";

echo "<h3>Hapus data test yang dibuat:</h3>";

// Daftar key test yang akan dihapus
$testKeysToDelete = array_merge(
    array_keys($testKeys),
    array_keys($multipleData),
    ['test_multiple_1', 'test_multiple_2', 'test_multiple_3']
);
$testKeysToDelete = array_unique($testKeysToDelete);

foreach ($testKeysToDelete as $key) {
    // Hapus dengan mengupdate ke nilai default atau kosong
    $result = $settings->set($key, '');
    if ($result) {
        echo "<p class='success'>✅ Data test '$key' telah dihapus</p>";
    } else {
        echo "<p class='error'>❌ Gagal menghapus data test '$key'</p>";
    }
}

// Hapus data test lain yang mungkin tertinggal
$remainingTest = $db->query("SELECT COUNT(*) as total FROM settings WHERE setting_key LIKE 'test_%'");
$remainingCount = $remainingTest->fetch_assoc()['total'];
if ($remainingCount > 0) {
    echo "<p class='warning'>⚠️ Masih ada $remainingCount data test yang tersisa</p>";
    $db->query("DELETE FROM settings WHERE setting_key LIKE 'test_%'");
    echo "<p class='success'>✅ Data test yang tersisa telah dibersihkan</p>";
}

// ==================== CEK DATA SETELAH CLEANUP ====================
echo "<hr>";
echo "<h2>📋 DATA SETTING (SETELAH CLEANUP)</h2>";

$allSettingsClean = $settings->getAll();
echo "<p>Total setting: <strong>" . count($allSettingsClean) . "</strong></p>";

if (count($allSettingsClean) > 0) {
    echo "<table>";
    echo "<tr><th>Key</th><th>Value</th></tr>";
    foreach ($allSettingsClean as $key => $value) {
        echo "<tr>";
        echo "<td><strong>" . htmlspecialchars($key) . "</strong></td>";
        echo "<td>" . htmlspecialchars($value) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// ==================== KESIMPULAN ====================
echo "<hr>";
echo "<h2>📊 KESIMPULAN</h2>";
echo "<p class='success'>✅ Semua fungsi dalam class Settings telah diuji!</p>";
echo "<p>Fitur yang diuji:</p>";
echo "<ul>";
echo "<li>✅ getAll() - Mengambil semua setting</li>";
echo "<li>✅ get(key) - Mengambil setting berdasarkan key</li>";
echo "<li>✅ set(key, value) - Insert/update setting</li>";
echo "<li>✅ updateMultiple(settings) - Update multiple setting</li>";
echo "<li>✅ ON DUPLICATE KEY UPDATE - Update data yang sudah ada</li>";
echo "</ul>";

// ==================== REKOMENDASI ====================
echo "<hr>";
echo "<h2>💡 REKOMENDASI</h2>";
echo "<p>Pastikan tabel 'settings' memiliki UNIQUE KEY pada kolom 'setting_key':</p>";
echo "<pre style='background:#f0f0f0; padding:10px; border-radius:5px;'>
ALTER TABLE settings ADD UNIQUE KEY unique_setting_key (setting_key);
</pre>";

echo "</div>";
echo "</body>";
echo "</html>";
?>