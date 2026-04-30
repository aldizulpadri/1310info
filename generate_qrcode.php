<?php
require_once 'classes/Database.php';

$database = new Database();
$conn = $database->getConnection();

// Path penyimpanan QR Code
$path = 'assets/qrcodes/';
if (!file_exists($path)) {
    mkdir($path, 0777, true);
}

// Fungsi untuk generate QR Code menggunakan Google Chart API
function generateQRCode($data, $filename) {
    $size = '300x300';
    $url = "https://chart.googleapis.com/chart?chs=$size&cht=qr&chl=" . urlencode($data) . "&choe=UTF-8";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $imageData = curl_exec($ch);
    curl_close($ch);
    
    if ($imageData !== false) {
        file_put_contents($filename, $imageData);
        return true;
    }
    return false;
}

// Atau gunakan fungsi alternatif jika tidak ada curl
function generateQRCodeAlt($data, $filename) {
    $size = '300';
    $url = "https://api.qrserver.com/v1/create-qr-code/?size=${size}x${size}&data=" . urlencode($data);
    
    $imageData = file_get_contents($url);
    
    if ($imageData !== false) {
        file_put_contents($filename, $imageData);
        return true;
    }
    return false;
}

$query = mysqli_query($conn, "SELECT * FROM pst_petugas");
$success = 0;
$failed = 0;

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <title>Generate QR Code Petugas</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .success { color: green; padding: 5px; margin: 3px 0; }
        .error { color: red; padding: 5px; margin: 3px 0; }
        h1 { color: #333; }
        hr { margin: 20px 0; }
        .summary { background: #e9ecef; padding: 15px; border-radius: 8px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔧 Generate QR Code Petugas</h1>
        <p>Menggunakan QR Code Generator Online</p>
        <hr>";

while ($petugas = mysqli_fetch_assoc($query)) {
    $nip = $petugas['nip'];
    $nama = $petugas['nama'];
    
    $filename = $path . $nip . '.png';
    $qr_path = $filename;
    
    // Generate QR Code dengan NIP
    if (function_exists('curl_init')) {
        $result = generateQRCode($nip, $filename);
    } else {
        $result = generateQRCodeAlt($nip, $filename);
    }
    
    if ($result) {
        // Update database dengan path QR Code
        $update = mysqli_query($conn, "UPDATE pst_petugas SET qr_code = '$qr_path' WHERE nip = '$nip'");
        
        if ($update) {
            echo "<div class='success'>✅ QR Code untuk <strong>$nama</strong> (NIP: $nip) berhasil dibuat</div>";
            $success++;
        } else {
            echo "<div class='error'>⚠️ QR Code berhasil dibuat tapi gagal update database untuk $nama</div>";
            $success++;
        }
    } else {
        echo "<div class='error'>❌ Gagal membuat QR Code untuk $nama (NIP: $nip)</div>";
        $failed++;
    }
}

echo "<div class='summary'>
        <strong>📊 Ringkasan:</strong><br>
        ✅ Berhasil: $success<br>
        ❌ Gagal: $failed
      </div>";
      
echo "<hr>
      <p>
          <a href='qr_view.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Lihat QR Code</a>
          <a href='qr_absensi.php' style='background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;'>Halaman Absensi</a>
      </p>
      </div>
      </body>
      </html>";
?>