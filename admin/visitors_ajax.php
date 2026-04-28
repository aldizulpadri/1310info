<?php
// File: admin/visitors_ajax.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Silakan login terlebih dahulu</div>';
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Settings.php';
require_once '../classes/QRManager.php';

// Buat koneksi database
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Koneksi database gagal</div>');
}

// Ambil setting dari database
$settingsModel = new Settings($db);
$settings = $settingsModel->getAll();

// Set variabel dari database
$satker = isset($settings['satker']) ? $settings['satker'] : 'BPS Kab Solok Selatan';
$baseUrl = isset($settings['base_url']) ? $settings['base_url'] : 'http://localhost/1310info';
$csv_url = isset($settings['csv_url']) ? $settings['csv_url'] : '';

// Inisialisasi QRManager
$qrManager = new QRManager($db);

// Ambil data dari Google Spreadsheet
$visitors = [];
$error = '';
$debug_info = '';

if (!empty($csv_url)) {
    $data = @file_get_contents($csv_url);
    if ($data !== false) {
        $rows = array_map("str_getcsv", explode("\n", $data));
        if (!empty($rows) && empty(end($rows)[0])) {
            array_pop($rows);
        }
        
        // Debug: lihat baris pertama (header)
        if (count($rows) > 0) {
            $debug_info .= "<br>Header: " . print_r($rows[0], true);
        }
        
        // Cari kolom yang berisi nomor telepon
        $header = $rows[0];
        $phoneColumnIndex = -1;
        $nameColumnIndex = -1;
        $dateColumnIndex = -1;
        
        foreach ($header as $index => $col) {
            $colLower = strtolower($col);
            if (strpos($colLower, 'phone') !== false || strpos($colLower, 'telp') !== false || strpos($colLower, 'wa') !== false || strpos($colLower, 'whatsapp') !== false) {
                $phoneColumnIndex = $index;
            }
            if (strpos($colLower, 'nama') !== false || strpos($colLower, 'name') !== false) {
                $nameColumnIndex = $index;
            }
            if (strpos($colLower, 'date') !== false || strpos($colLower, 'tanggal') !== false || strpos($colLower, 'timestamp') !== false) {
                $dateColumnIndex = $index;
            }
        }
        
        // Jika tidak ditemukan, gunakan urutan default
        if ($phoneColumnIndex == -1) $phoneColumnIndex = 3;
        if ($nameColumnIndex == -1) $nameColumnIndex = 2;
        if ($dateColumnIndex == -1) $dateColumnIndex = 0;
        
        $startRow = 1; // Skip header
        
        for ($i = $startRow; $i < count($rows); $i++) {
            if (count($rows[$i]) >= 4 && !empty($rows[$i][0])) {
                $date = $rows[$i][$dateColumnIndex] ?? '';
                $name = $rows[$i][$nameColumnIndex] ?? '';
                $phone = $rows[$i][$phoneColumnIndex] ?? '';
                
                // Ekstrak waktu dari timestamp jika ada
                $time = '';
                if (strpos($date, ' ') !== false) {
                    $parts = explode(' ', $date);
                    $date = $parts[0] ?? '';
                    $time = $parts[1] ?? '';
                }
                
                // Debug untuk nomor telepon
                if (!empty($phone)) {
                    $debug_info .= "<br>Row $i - Nama: $name, Phone raw: '$phone'";
                }
                
                // Bersihkan nomor telepon
                $cleanPhone = cleanPhoneNumber($phone);
                $formattedPhone = formatPhoneNumber($phone);
                
                $visitors[] = [
                    'no' => $i - $startRow + 1,
                    'date' => $date,
                    'time' => $time,
                    'name' => $name,
                    'phone_raw' => $phone,
                    'phone_clean' => $cleanPhone,
                    'phone_formatted' => $formattedPhone,
                    'has_phone' => !empty($cleanPhone) && strlen($cleanPhone) > 8
                ];
            }
        }
    } else {
        $error = "Gagal mengambil data dari Google Spreadsheet. Pastikan URL sudah benar dan spreadsheet dipublikasikan.";
    }
} else {
    $error = "URL Google Spreadsheet belum diatur di Pengaturan";
}

// Fungsi untuk membersihkan nomor telepon
function cleanPhoneNumber($phone) {
    if (empty($phone)) return '';
    
    // Hanya ambil angka
    $clean = preg_replace('/[^0-9]/', '', $phone);
    
    // Jika kosong setelah dibersihkan
    if (empty($clean)) return '';
    
    // Jika mulai dengan 0, ganti menjadi 62
    if (substr($clean, 0, 1) == '0') {
        $clean = '62' . substr($clean, 1);
    }
    // Jika tidak mulai dengan 62, tambahkan 62
    else if (substr($clean, 0, 2) != '62') {
        $clean = '62' . $clean;
    }
    
    return $clean;
}

// Fungsi untuk memformat nomor telepon agar mudah dibaca
function formatPhoneNumber($phone) {
    if (empty($phone)) return '-';
    $clean = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($clean) >= 10) {
        $first = substr($clean, 0, 4);
        $second = substr($clean, 4, 4);
        $third = substr($clean, 8);
        return $first . '-' . $second . '-' . $third;
    }
    return $clean;
}

// Dapatkan QR yang sudah dikirim
$sentQRs = $qrManager->getAllSentQR();
$sentStatus = [];
foreach ($sentQRs as $qr) {
    $sentStatus[$qr['nomor_antrian']] = true;
}

// Hitung total dengan nomor WA valid
$totalWithPhone = 0;
foreach ($visitors as $v) {
    if ($v['has_phone']) $totalWithPhone++;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tamu - <?php echo htmlspecialchars($satker); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="fade-in">
    <div class="flex flex-wrap justify-between items-center pb-4 mb-6 border-b border-gray-200 gap-3">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-users text-blue-600 mr-2"></i>
            Data Tamu (Buku Tamu)
        </h1>
        <div class="flex gap-2">
            <button onclick="refreshData()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-sync-alt mr-2"></i>Refresh Data
            </button>
            <button onclick="sendBulkToAll()" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                <i class="fas fa-paper-plane mr-2"></i>Kirim Massal
            </button>
        </div>
    </div>

    <div id="alert-message"></div>

    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
        </div>
    <?php endif; ?>

    <!-- Debug Info (Hapus setelah selesai) -->
    <?php if (!empty($debug_info) && false): ?>
        <div class="bg-gray-100 border border-gray-400 text-gray-700 px-4 py-3 rounded mb-4 text-xs font-mono">
            <?php echo $debug_info; ?>
        </div>
    <?php endif; ?>

    <!-- Daftar Tamu -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-list text-blue-600 mr-2"></i>
                Daftar Tamu
            </h5>
            <p class="text-sm text-gray-500 mt-1">
                Total: <?php echo count($visitors); ?> tamu | 
                <span class="text-green-600"><?php echo $totalWithPhone; ?> memiliki nomor WA</span>
            </p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. WhatsApp</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($visitors)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                <i class="fas fa-inbox text-3xl mb-2 block"></i>
                                Belum ada data tamu. Pastikan Google Spreadsheet sudah dipublikasikan.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($visitors as $visitor): ?>
                            <?php 
                            $nomor_antrian = date('Ymd', strtotime($visitor['date'])) . '-' . str_pad($visitor['no'], 3, '0', STR_PAD_LEFT);
                            $isSent = isset($sentStatus[$nomor_antrian]);
                            ?>
                            <tr class="hover:bg-gray-50 transition-colors" 
                                data-phone="<?php echo $visitor['phone_clean']; ?>" 
                                data-name="<?php echo htmlspecialchars($visitor['name']); ?>" 
                                data-index="<?php echo $visitor['no']; ?>" 
                                data-date="<?php echo $visitor['date']; ?>"
                                data-time="<?php echo $visitor['time']; ?>">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $visitor['no']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo !empty($visitor['date']) ? date('d/m/Y', strtotime($visitor['date'])) : '-'; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $visitor['time'] ?: '-'; ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900 font-medium"><?php echo htmlspecialchars($visitor['name']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <?php if ($visitor['has_phone']): ?>
                                        <div class="flex items-center gap-2">
                                            <a href="https://wa.me/<?php echo $visitor['phone_clean']; ?>" 
                                               target="_blank" class="text-green-600 hover:text-green-800 inline-flex items-center gap-1">
                                                <i class="fab fa-whatsapp"></i> 
                                                <?php echo htmlspecialchars($visitor['phone_formatted']); ?>
                                            </a>
                                            <button onclick="copyToClipboard('<?php echo $visitor['phone_clean']; ?>')" 
                                                    class="text-gray-400 hover:text-gray-600" title="Salin nomor">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-gray-400 italic">
                                            <?php echo !empty($visitor['phone_raw']) ? 'Format salah: ' . htmlspecialchars($visitor['phone_raw']) : 'Tidak ada nomor'; ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($isSent): ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> link Terkirim
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i> Baru
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <?php if ($visitor['has_phone'] && !$isSent): ?>
                                        <button onclick="sendQRCode('<?php echo $visitor['no']; ?>', '<?php echo addslashes($visitor['name']); ?>', '<?php echo $visitor['phone_clean']; ?>', '<?php echo $visitor['date']; ?>', '<?php echo $visitor['time']; ?>')" 
                                                class="px-3 py-1 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition inline-flex items-center gap-1">
                                            <i class="fas fa-paper-plane"></i> Kirim Link
                                        </button>
                                    <?php elseif ($isSent): ?>
                                        <span class="px-3 py-1 bg-gray-200 text-gray-500 rounded-lg text-sm">
                                            <i class="fas fa-check mr-1"></i> Terkirim
                                        </span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 bg-gray-300 text-gray-500 rounded-lg cursor-not-allowed text-sm" title="Nomor tidak valid: <?php echo htmlspecialchars($visitor['phone_raw']); ?>">
                                            No WA Valid
                                        </span>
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

<script>
function refreshData() {
    if (typeof loadContent === 'function') {
        loadContent('visitors_ajax.php');
    } else {
        location.reload();
    }
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        Swal.fire('Berhasil!', 'Nomor telepon disalin', 'success');
    }).catch(() => {
        Swal.fire('Gagal', 'Tidak dapat menyalin nomor', 'error');
    });
}

function sendQRCode(no, name, phone, date, time) {
    if (!phone || phone === '' || phone.length < 10) {
        Swal.fire('Error', 'Nomor telepon tidak valid', 'error');
        return;
    }
    
    let whatsappNumber = phone;
    if (!whatsappNumber.startsWith('62')) {
        if (whatsappNumber.startsWith('0')) {
            whatsappNumber = '62' + whatsappNumber.substring(1);
        } else {
            whatsappNumber = '62' + whatsappNumber;
        }
    }
    
    let dateStr = date;
    if (dateStr.includes('-')) {
        dateStr = dateStr.replace(/-/g, '');
    } else if (dateStr.includes('/')) {
        let parts = dateStr.split('/');
        dateStr = parts[2] + parts[1] + parts[0];
    }
    
    const uniqueCode = dateStr + '-' + String(no).padStart(3, '0');
    const baseUrl = '<?php echo $baseUrl; ?>';
    const feedbackLink = `${baseUrl}/feedback.php?kode=${uniqueCode}`;
    
    $.ajax({
        url: 'save_qr_code.php',
        type: 'POST',
        data: {
            nomor_antrian: uniqueCode,
            visitor_name: name,
            visitor_phone: phone
        },
        dataType: 'json'
    });
    
    // PESAN SEDERHANA - Link di awal agar langsung terlihat
    const message = 
        `${feedbackLink}\n\n` +
        `Halo ${name},\n\n` +
        `Terima kasih telah berkunjung ke <?php echo addslashes($satker); ?>.\n\n` +
        `Mohon klik link di atas untuk memberikan penilaian Anda.\n\n` +
        `Terima kasih!`;
    
    const encodedMessage = encodeURIComponent(message);
    const waUrl = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;
    
    Swal.fire({
        title: 'Konfirmasi',
        html: `<p>Kirim ke <strong>${name}</strong> (${whatsappNumber})</p><p class="text-xs break-all mt-2">Link: ${feedbackLink}</p>`,
        showCancelButton: true,
        confirmButtonText: '<i class="fab fa-whatsapp"></i> Kirim',
        confirmButtonColor: '#25D366'
    }).then((result) => {
        if (result.isConfirmed) {
            window.open(waUrl, '_blank');
            Swal.fire('Berhasil!', 'Pesan WhatsApp akan terbuka.', 'success');
            
            const row = event.target.closest('tr');
            if (row) {
                const statusCell = row.querySelector('td:nth-child(6)');
                if (statusCell) {
                    statusCell.innerHTML = '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800"><i class="fas fa-check-circle mr-1"></i> Link Terkirim</span>';
                }
                const actionCell = row.querySelector('td:nth-child(7)');
                if (actionCell) {
                    actionCell.innerHTML = '<span class="px-3 py-1 bg-gray-200 text-gray-500 rounded-lg text-sm"><i class="fas fa-check mr-1"></i> Terkirim</span>';
                }
            }
        }
    });
}

function sendBulkToAll() {
    const rows = document.querySelectorAll('tbody tr');
    const notSent = [];
    
    rows.forEach(row => {
        const statusCell = row.querySelector('td:nth-child(6) span');
        const isSent = statusCell && statusCell.innerText.includes('Terkirim');
        const phone = row.getAttribute('data-phone');
        const name = row.getAttribute('data-name');
        const no = row.getAttribute('data-index');
        const date = row.getAttribute('data-date');
        const time = row.getAttribute('data-time') || '';
        
        if (!isSent && phone && phone !== '' && phone.length >= 10) {
            notSent.push({ no, name, phone, date, time });
        }
    });
    
    if (notSent.length === 0) {
        Swal.fire('Info', 'Semua tamu sudah dikirim atau tidak memiliki nomor WA valid', 'info');
        return;
    }
    
    Swal.fire({
        title: 'Kirim Massal',
        html: `Kirim 2 pesan (kata-kata + link) ke <strong>${notSent.length}</strong> tamu?<br><br>Setiap tamu akan membuka 2 tab baru.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Kirim Semua!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            let count = 0;
            notSent.forEach((visitor, index) => {
                // Kirim setiap tamu dengan jeda 5 detik antar tamu
                setTimeout(() => {
                    sendQRCode(visitor.no, visitor.name, visitor.phone, visitor.date, visitor.time);
                    count++;
                    if (index === notSent.length - 1) {
                        setTimeout(() => {
                            Swal.fire('Selesai!', `${count} tamu telah diproses (2 pesan per tamu)`, 'success');
                            setTimeout(() => refreshData(), 3000);
                        }, 5000);
                    }
                }, index * 8000); // Jeda 8 detik antar tamu
            });
        }
    });
}
function sendBulkToAll() {
    const rows = document.querySelectorAll('tbody tr');
    const notSent = [];
    
    rows.forEach(row => {
        const statusCell = row.querySelector('td:nth-child(6) span');
        const isSent = statusCell && statusCell.innerText.includes('Terkirim');
        const phone = row.getAttribute('data-phone');
        const name = row.getAttribute('data-name');
        const no = row.getAttribute('data-index');
        const date = row.getAttribute('data-date');
        const time = row.getAttribute('data-time') || '';
        
        if (!isSent && phone && phone !== '' && phone.length >= 10) {
            notSent.push({ no, name, phone, date, time });
        }
    });
    
    if (notSent.length === 0) {
        Swal.fire('Info', 'Semua tamu sudah dikirim atau tidak memiliki nomor WA valid', 'info');
        return;
    }
    
    Swal.fire({
        title: 'Kirim Massal',
        html: `Kirim link Code ke <strong>${notSent.length}</strong> tamu?<br><br>Setiap tamu akan dibuka di tab baru.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Kirim Semua!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            let count = 0;
            notSent.forEach((visitor, index) => {
                setTimeout(() => {
                    sendQRCode(visitor.no, visitor.name, visitor.phone, visitor.date, visitor.time);
                    count++;
                    if (index === notSent.length - 1) {
                        setTimeout(() => {
                            Swal.fire('Selesai!', `${count} link Code telah dikirim`, 'success');
                            setTimeout(() => refreshData(), 2000);
                        }, 3000);
                    }
                }, index * 3000);
            });
        }
    });
}
</script>
</body>
</html>