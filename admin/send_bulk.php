<?php
// File: admin/send_bulk.php
ob_clean();
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/QRManager.php';
require_once '../classes/Settings.php';

$database = new Database();
$db = $database->getConnection();
$qrManager = new QRManager($db);
$settings = new Settings($db);

$baseUrl = $settings->get('base_url') ?? 'http://localhost/1310info';

// Ambil data dari Google Spreadsheet
$csv_url = $settings->get('csv_url') ?? '';
$visitors = [];

if (!empty($csv_url)) {
    $data = @file_get_contents($csv_url);
    if ($data !== false) {
        $rows = array_map("str_getcsv", explode("\n", $data));
        if (!empty($rows) && empty(end($rows)[0])) {
            array_pop($rows);
        }
        
        // Skip header, mulai dari baris 1
        for ($i = 1; $i < count($rows); $i++) {
            if (count($rows[$i]) >= 4 && !empty($rows[$i][2])) {
                $tanggal = $rows[$i][0] ?? date('Y-m-d');
                $visitors[] = [
                    'no' => $i,
                    'date' => $tanggal,
                    'time' => $rows[$i][1] ?? '',
                    'name' => trim($rows[$i][2]),
                    'phone' => trim($rows[$i][3]),
                    'status' => $rows[$i][4] ?? ''
                ];
            }
        }
    }
}

// Get sent QR codes
$sentQR = $qrManager->getAllSentQR();
$sentStatus = [];
foreach ($sentQR as $sq) {
    $sentStatus[$sq['nomor_antrian']] = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim QR Massal - BPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .loading-spinner {
            animation: spin 1s linear infinite;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                <h1 class="text-2xl font-bold text-white">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Kirim QR Code Massal
                </h1>
                <p class="text-blue-100 mt-1">Kirim link feedback via WhatsApp ke tamu yang terdaftar</p>
            </div>
            
            <div class="p-6">
                <!-- Statistik -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-blue-50 rounded-lg p-4 text-center">
                        <p class="text-2xl font-bold text-blue-600"><?php echo count($visitors); ?></p>
                        <p class="text-sm text-gray-600">Total Tamu</p>
                    </div>
                    <div class="bg-green-50 rounded-lg p-4 text-center">
                        <p class="text-2xl font-bold text-green-600"><?php echo count($sentStatus); ?></p>
                        <p class="text-sm text-gray-600">Sudah Dikirim</p>
                    </div>
                    <div class="bg-yellow-50 rounded-lg p-4 text-center">
                        <p class="text-2xl font-bold text-yellow-600"><?php echo count($visitors) - count($sentStatus); ?></p>
                        <p class="text-sm text-gray-600">Belum Dikirim</p>
                    </div>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="flex gap-3 mb-6">
                    <button onclick="sendSelected()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim yang Dipilih
                    </button>
                    <button onclick="sendAll()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        <i class="fas fa-check-double mr-2"></i>Kirim Semua (Belum Dikirim)
                    </button>
                    <button onclick="refreshPage()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                </div>
                
                <!-- Daftar Tamu -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left">
                                    <input type="checkbox" id="selectAll" class="rounded">
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. WhatsApp</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="visitorTable">
                            <?php if (empty($visitors)): ?>
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        <i class="fas fa-users text-4xl mb-2"></i>
                                        <p>Belum ada data tamu</p>
                                        <p class="text-sm">Pastikan URL Google Spreadsheet sudah diatur di Pengaturan</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($visitors as $visitor): ?>
                                    <?php 
                                    $nomor_antrian = date('Ymd', strtotime($visitor['date'])) . '-' . str_pad($visitor['no'], 3, '0', STR_PAD_LEFT);
                                    $isSent = isset($sentStatus[$nomor_antrian]);
                                    $phone_clean = preg_replace('/[^0-9]/', '', $visitor['phone']);
                                    ?>
                                    <tr data-index="<?php echo $visitor['no']; ?>" data-name="<?php echo htmlspecialchars($visitor['name']); ?>" data-phone="<?php echo $visitor['phone']; ?>" data-date="<?php echo $visitor['date']; ?>" class="hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            <input type="checkbox" class="visitor-check" data-no="<?php echo $visitor['no']; ?>" <?php echo $isSent ? 'disabled' : ''; ?>>
                                        </td>
                                        <td class="px-4 py-3 text-sm"><?php echo $visitor['no']; ?></td>
                                        <td class="px-4 py-3 text-sm"><?php echo date('d/m/Y', strtotime($visitor['date'])); ?></td>
                                        <td class="px-4 py-3 text-sm font-medium"><?php echo htmlspecialchars($visitor['name']); ?></td>
                                        <td class="px-4 py-3 text-sm">
                                            <?php if (!empty($phone_clean)): ?>
                                                <a href="https://wa.me/62<?php echo $phone_clean; ?>" target="_blank" class="text-green-600 hover:text-green-800">
                                                    <i class="fab fa-whatsapp"></i> <?php echo $visitor['phone']; ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-gray-400">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3">
                                            <?php if ($isSent): ?>
                                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                                    <i class="fas fa-check-circle"></i> Terkirim
                                                </span>
                                            <?php else: ?>
                                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-clock"></i> Belum
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3">
                                            <?php if (!$isSent && !empty($phone_clean)): ?>
                                                <button onclick="sendSingle(<?php echo $visitor['no']; ?>)" class="text-blue-600 hover:text-blue-800">
                                                    <i class="fas fa-paper-plane"></i> Kirim
                                                </button>
                                            <?php elseif ($isSent): ?>
                                                <span class="text-gray-400">Sudah terkirim</span>
                                            <?php else: ?>
                                                <span class="text-gray-400">No HP tidak valid</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 text-center">
            <div class="loading-spinner w-12 h-12 border-4 border-blue-600 border-t-transparent rounded-full mx-auto mb-4"></div>
            <p class="text-gray-700" id="loadingText">Memproses...</p>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    // Select All
    document.getElementById('selectAll').onclick = function() {
        document.querySelectorAll('.visitor-check:not(:disabled)').forEach(cb => {
            cb.checked = this.checked;
        });
    };
    
    function showLoading(text = 'Memproses...') {
        document.getElementById('loadingText').innerText = text;
        document.getElementById('loadingOverlay').classList.remove('hidden');
    }
    
    function hideLoading() {
        document.getElementById('loadingOverlay').classList.add('hidden');
    }
    
    function refreshPage() {
        location.reload();
    }
    
    function sendSingle(no) {
        const row = document.querySelector(`tr[data-index="${no}"]`);
        if (!row) return;
        
        const name = row.getAttribute('data-name');
        const phone = row.getAttribute('data-phone');
        const date = row.getAttribute('data-date');
        
        if (!phone || phone === '') {
            Swal.fire('Error', 'Nomor telepon tidak tersedia', 'error');
            return;
        }
        
        processSend(no, name, phone, date);
    }
    
    function sendSelected() {
        const selected = [];
        document.querySelectorAll('.visitor-check:checked:not(:disabled)').forEach(cb => {
            const no = cb.getAttribute('data-no');
            const row = document.querySelector(`tr[data-index="${no}"]`);
            if (row) {
                selected.push({
                    no: no,
                    name: row.getAttribute('data-name'),
                    phone: row.getAttribute('data-phone'),
                    date: row.getAttribute('data-date')
                });
            }
        });
        
        if (selected.length === 0) {
            Swal.fire('Peringatan', 'Pilih minimal satu tamu yang belum dikirim', 'warning');
            return;
        }
        
        Swal.fire({
            title: 'Konfirmasi',
            text: `Kirim QR Code ke ${selected.length} tamu?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Kirim!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                sendBatch(selected);
            }
        });
    }
    
    function sendAll() {
        const notSent = [];
        document.querySelectorAll('.visitor-check:not(:disabled)').forEach(cb => {
            const no = cb.getAttribute('data-no');
            const row = document.querySelector(`tr[data-index="${no}"]`);
            if (row && row.getAttribute('data-phone')) {
                notSent.push({
                    no: no,
                    name: row.getAttribute('data-name'),
                    phone: row.getAttribute('data-phone'),
                    date: row.getAttribute('data-date')
                });
            }
        });
        
        if (notSent.length === 0) {
            Swal.fire('Info', 'Semua tamu sudah dikirim QR Code', 'info');
            return;
        }
        
        Swal.fire({
            title: 'Kirim Massal',
            html: `Kirim ke <strong>${notSent.length}</strong> tamu?<br><br>Pesan akan dibuka di WhatsApp dan Anda harus klik Send manual.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Kirim Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                sendBatch(notSent);
            }
        });
    }
    
    function sendBatch(visitors) {
        let index = 0;
        
        function sendNext() {
            if (index >= visitors.length) {
                hideLoading();
                Swal.fire('Selesai!', `Semua ${visitors.length} QR Code telah diproses`, 'success').then(() => {
                    refreshPage();
                });
                return;
            }
            
            const visitor = visitors[index];
            index++;
            
            showLoading(`Mengirim ke ${visitor.name} (${index}/${visitors.length})`);
            
            $.ajax({
                url: 'send_qr_process.php',
                type: 'POST',
                data: {
                    nomor_antrian: visitor.date.replace(/-/g, '') + '-' + String(visitor.no).padStart(3, '0'),
                    visitor_name: visitor.name,
                    visitor_phone: visitor.phone
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.whatsapp_url) {
                        // Buka WhatsApp di tab baru
                        window.open(response.whatsapp_url, '_blank');
                        
                        // Tunggu sebentar sebelum kirim berikutnya
                        setTimeout(sendNext, 3000);
                    } else {
                        console.error('Error:', response.message);
                        setTimeout(sendNext, 1000);
                    }
                },
                error: function() {
                    setTimeout(sendNext, 1000);
                }
            });
        }
        
        sendNext();
    }
    
    function processSend(no, name, phone, date) {
        showLoading(`Mempersiapkan QR Code untuk ${name}...`);
        
        $.ajax({
            url: 'send_qr_process.php',
            type: 'POST',
            data: {
                nomor_antrian: date.replace(/-/g, '') + '-' + String(no).padStart(3, '0'),
                visitor_name: name,
                visitor_phone: phone
            },
            dataType: 'json',
            success: function(response) {
                hideLoading();
                
                if (response.success && response.whatsapp_url) {
                    Swal.fire({
                        title: 'Berhasil!',
                        html: `
                            <div class="text-left">
                                <p><strong>Nama:</strong> ${name}</p>
                                <p><strong>No. HP:</strong> ${phone}</p>
                                <hr class="my-3">
                                <p>Klik tombol di bawah untuk membuka WhatsApp:</p>
                            </div>
                        `,
                        icon: 'success',
                        showConfirmButton: false,
                        showCancelButton: true,
                        cancelButtonText: 'Tutup',
                        confirmButtonText: 'Buka WhatsApp',
                        confirmButtonColor: '#25D366',
                        didOpen: () => {
                            const btn = Swal.getConfirmButton();
                            btn.onclick = () => {
                                window.open(response.whatsapp_url, '_blank');
                                Swal.close();
                                setTimeout(() => refreshPage(), 2000);
                            };
                        }
                    });
                } else {
                    Swal.fire('Gagal', response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                hideLoading();
                Swal.fire('Error', 'Terjadi kesalahan: ' + error, 'error');
            }
        });
    }
    </script>
</body>
</html>