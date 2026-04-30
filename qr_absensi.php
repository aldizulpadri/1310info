<?php
session_start();
require_once 'classes/Database.php';

// Koneksi database
$database = new Database();
$conn = $database->getConnection();

$message = '';
$message_type = '';
$petugas_terpilih = null;

// Proses absensi jika ada NIP dari scan
if (isset($_GET['nip']) && !empty($_GET['nip'])) {
    $nip = mysqli_real_escape_string($conn, $_GET['nip']);
    
    // Cek apakah sudah absen hari ini
    $cek_absen = mysqli_query($conn, "SELECT * FROM absensi 
                                       WHERE nip = '$nip' 
                                       AND DATE(tanggal) = CURDATE()");
    
    if (mysqli_num_rows($cek_absen) > 0) {
        $message = "Petugas sudah melakukan absensi hari ini!";
        $message_type = "error";
    } else {
        // Ambil data petugas
        $query = mysqli_query($conn, "SELECT * FROM pst_petugas WHERE nip = '$nip'");
        $petugas = mysqli_fetch_assoc($query);
        
        if ($petugas) {
            // Simpan absensi
            $jam_absen = date('H:i:s');
            $tanggal = date('Y-m-d');
            
            $insert = mysqli_query($conn, "INSERT INTO absensi (nip, nama, jabatan, tanggal, jam_masuk, status) 
                                           VALUES ('{$petugas['nip']}', '{$petugas['nama']}', '{$petugas['jabatan']}', 
                                                   '$tanggal', '$jam_absen', 'Hadir')");
            
            if ($insert) {
                $message = "Absensi berhasil! Selamat bekerja, " . $petugas['nama'];
                $message_type = "success";
                $petugas_terpilih = $petugas;
            } else {
                $message = "Gagal menyimpan absensi: " . mysqli_error($conn);
                $message_type = "error";
            }
        } else {
            $message = "QR Code tidak valid! Petugas tidak ditemukan.";
            $message_type = "error";
        }
    }
}

// Ambil rekap absensi hari ini
$rekap_absen = mysqli_query($conn, "SELECT * FROM absensi WHERE DATE(tanggal) = CURDATE() ORDER BY jam_masuk DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Absensi Petugas - QR Code Scanner</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 500px;
            margin: 0 auto;
        }
        
        /* Card Style */
        .card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            font-size: 14px;
        }
        
        /* Button Styles */
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102,126,234,0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102,126,234,0.5);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        /* Scanner Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.95);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            overflow: hidden;
            animation: slideUp 0.3s ease;
        }
        
        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-header {
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            font-size: 20px;
        }
        
        .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 28px;
            cursor: pointer;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        #reader {
            width: 100%;
            margin: 0 auto;
        }
        
        .info-text {
            text-align: center;
            margin-top: 15px;
            color: #666;
            font-size: 14px;
        }
        
        /* Alert Styles */
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        /* Petugas Info */
        .petugas-info {
            margin-top: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .petugas-info p {
            margin: 8px 0;
        }
        
        /* Tabel Rekap */
        .rekap-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .rekap-table th,
        .rekap-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .rekap-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        .rekap-table tr:hover {
            background: #f8f9fa;
        }
        
        .empty-data {
            text-align: center;
            padding: 30px;
            color: #999;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }
        
        /* Loading Spinner */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(0,0,0,.1);
            border-radius: 50%;
            border-top-color: #667eea;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        @media (max-width: 768px) {
            .card {
                padding: 20px;
            }
            
            .btn {
                padding: 12px 24px;
                font-size: 14px;
            }
            
            .btn-group {
                gap: 10px;
            }
        }
    </style>
    <script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>
</head>
<body>
    <div class="container">
        <!-- Card Utama -->
        <div class="card">
            <div class="header">
                <h1>📱 Absensi Petugas</h1>
                <p>Scan QR Code untuk melakukan absensi</p>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <span><?php echo $message_type == 'success' ? '✅' : '❌'; ?></span>
                    <span><?php echo htmlspecialchars($message); ?></span>
                </div>
            <?php endif; ?>
            
            <?php if ($petugas_terpilih && $message_type == 'success'): ?>
                <div class="petugas-info">
                    <p><strong>👤 Nama:</strong> <?php echo htmlspecialchars($petugas_terpilih['nama']); ?></p>
                    <p><strong>🆔 NIP:</strong> <?php echo htmlspecialchars($petugas_terpilih['nip']); ?></p>
                    <p><strong>💼 Jabatan:</strong> <?php echo htmlspecialchars($petugas_terpilih['jabatan']); ?></p>
                    <p><strong>⏰ Jam Absen:</strong> <?php echo date('H:i:s'); ?></p>
                    <p><strong>📅 Tanggal:</strong> <?php echo date('d-m-Y'); ?></p>
                </div>
            <?php endif; ?>
            
            <div class="btn-group">
                <button class="btn btn-primary" onclick="openScanner()">
                    📷 Absensi
                </button>
                <a href="javascript:history.back()" class="btn btn-secondary">
                    ↩️ Kembali
                </a>
            </div>
        </div>
        
        <!-- Card Rekap Absensi -->
        <div class="card">
            <div class="header">
                <h3>📋 Rekap Absensi Hari Ini</h3>
                <p><?php echo date('d-m-Y'); ?></p>
            </div>
            
            <table class="rekap-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($rekap_absen) > 0): ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($rekap_absen)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo $row['jam_masuk']; ?></td>
                                <td>✅ <?php echo $row['status']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="empty-data">
                                Belum ada absensi hari ini
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Modal Scanner -->
    <div id="scannerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>🔍 Scan QR Code</h3>
                <button class="close-btn" onclick="closeScanner()">&times;</button>
            </div>
            <div class="modal-body">
                <div id="reader"></div>
                <div id="scannerStatus" class="info-text">
                    Arahkan kamera ke QR Code petugas...
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let html5QrCode = null;
        let isScanning = false;
        
        function openScanner() {
            const modal = document.getElementById('scannerModal');
            modal.classList.add('active');
            startScanner();
        }
        
        function closeScanner() {
            const modal = document.getElementById('scannerModal');
            modal.classList.remove('active');
            if (html5QrCode && isScanning) {
                html5QrCode.stop().then(() => {
                    isScanning = false;
                    console.log("Scanner stopped");
                }).catch(err => {
                    console.log("Error stopping scanner: ", err);
                });
            }
        }
        
        function startScanner() {
            const readerElement = document.getElementById('reader');
            const statusElement = document.getElementById('scannerStatus');
            
            // Bersihkan reader element
            readerElement.innerHTML = '';
            
            const config = {
                fps: 10,
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0
            };
            
            html5QrCode = new Html5Qrcode("reader");
            
            html5QrCode.start(
                { facingMode: "environment" },
                config,
                (decodedText, decodedResult) => {
                    // QR Code berhasil discan - decodedText adalah NIP
                    if (isScanning) {
                        isScanning = false;
                        statusElement.innerHTML = '<span class="spinner"></span> Memproses absensi...';
                        
                        // Stop scanner
                        html5QrCode.stop().then(() => {
                            // Redirect dengan NIP yang discan
                            window.location.href = 'qr_absensi.php?nip=' + decodedText;
                        }).catch(err => {
                            console.log("Error stopping scanner: ", err);
                            window.location.href = 'qr_absensi.php?nip=' + decodedText;
                        });
                    }
                },
                (errorMessage) => {
                    // Error scanning - hanya log saja
                    // console.log("Scan error: ", errorMessage);
                }
            ).then(() => {
                isScanning = true;
                statusElement.innerHTML = '✅ Kamera aktif. Arahkan ke QR Code petugas...';
            }).catch(err => {
                console.error("Error starting scanner: ", err);
                statusElement.innerHTML = '❌ Gagal mengakses kamera. Pastikan Anda mengizinkan akses kamera.';
                statusElement.style.color = '#721c24';
            });
        }
        
        // Tutup modal dengan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeScanner();
            }
        });
        
        // Prevent body scroll when modal open
        function toggleBodyScroll(disable) {
            if (disable) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }
        
        // Observer untuk modal state
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.attributeName === 'class') {
                    const modal = document.getElementById('scannerModal');
                    if (modal.classList.contains('active')) {
                        toggleBodyScroll(true);
                    } else {
                        toggleBodyScroll(false);
                    }
                }
            });
        });
        
        observer.observe(document.getElementById('scannerModal'), { attributes: true });
    </script>
</body>
</html>