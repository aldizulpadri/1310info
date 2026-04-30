<?php
// File: buku_tamu.php (di root folder)
session_start();
require_once 'classes/Database.php';
require_once 'classes/BaseModel.php';
require_once 'classes/BukuTamu.php';
require_once 'classes/Settings.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("Koneksi database gagal");
}

$bukuTamu = new BukuTamu($db);
$settingsModel = new Settings($db);
$settings = $settingsModel->getAll();

$satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';
$baseUrl = $settings['base_url'] ?? 'http://localhost/1310info';

$message = '';
$error = '';
$success = false;
$existingVisitor = null;
$showShortForm = false;
$visitCount = 0;
$tempName = '';
$tempPhone = '';

// Proses submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'check') {
        // Cek tamu berdasarkan nama dan no hp
        $nama = trim($_POST['nama'] ?? '');
        $nomor_telp = trim($_POST['nomor_telp'] ?? '');
        
        if (empty($nama) || empty($nomor_telp)) {
            $error = "Nama dan No. Telepon wajib diisi untuk pengecekan";
        } else {
            $existingVisitor = $bukuTamu->checkExistingVisitor($nama, $nomor_telp);
            if ($existingVisitor) {
                $showShortForm = true;
                $visitCount = $bukuTamu->getVisitCount($nama, $nomor_telp);
            } else {
                // Tamu baru, arahkan ke form lengkap
                $showShortForm = false;
                $_SESSION['temp_name'] = $nama;
                $_SESSION['temp_phone'] = $nomor_telp;
            }
        }
    }
    
    elseif ($action === 'save_full') {
        // Tamu baru - simpan data lengkap
        $data = [
           
            'email_address' => $_POST['email_address'] ?? '',
            'nama' => $_POST['nama'],
            'alamat' => $_POST['alamat'] ?? '',
            'pekerjaan' => $_POST['pekerjaan'] ?? '',
            'asal_instansi' => $_POST['asal_instansi'] ?? '',
            'tujuan_kunjungan' => $_POST['tujuan_kunjungan'] ?? '',
            'nomor_telp' => $_POST['nomor_telp']
        ];
        
        if ($bukuTamu->createFull($data)) {
            $success = true;
            $message = "Terima kasih! Data kunjungan Anda telah tersimpan.";
            unset($_SESSION['temp_name'], $_SESSION['temp_phone']);
        } else {
            $error = "Gagal menyimpan data. Silakan coba lagi.";
        }
    }
    
    elseif ($action === 'save_return') {
        // Tamu lama - simpan kunjungan baru dengan data yang sama
        $existingId = $_POST['existing_id'];
        $existingData = $bukuTamu->getById($existingId);
        
        if ($existingData) {
            $data = [
               
                'email_address' => $existingData['email_address'],
                'nama' => $existingData['nama'],
                'alamat' => $existingData['alamat'],
                'pekerjaan' => $existingData['pekerjaan'],
                'asal_instansi' => $existingData['asal_instansi'],
                'tujuan_kunjungan' => $_POST['tujuan_kunjungan'] ?? '',
                'nomor_telp' => $existingData['nomor_telp']
            ];
            
            if ($bukuTamu->addReturnVisit($data)) {
                $success = true;
                $message = "Terima kasih! Kunjungan Anda telah dicatat.";
            } else {
                $error = "Gagal menyimpan data. Silakan coba lagi.";
            }
        } else {
            $error = "Data tidak ditemukan.";
        }
    }
}

// Ambil data dari session untuk tamu baru
if (isset($_SESSION['temp_name']) && !$showShortForm && !$success) {
    $tempName = $_SESSION['temp_name'];
    $tempPhone = $_SESSION['temp_phone'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - <?php echo htmlspecialchars($satker); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            min-height: 100vh;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        input:focus, select:focus, textarea:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
            outline: none;
        }
        <style>
    /* Tambahkan di head section */
    .logo-bps {
        width: 70px;
        height: 70px;
        object-fit: contain;
    }
    
    @media (max-width: 640px) {
        .logo-bps {
            width: 50px;
            height: 50px;
        }
    }
    .back-btn {
  display:flex; align-items:center; gap:7px;
  padding:8px 16px; border-radius:99px;
  background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.15);
  color:rgba(255,255,255,.7); font-size:13px; font-weight:500;
  cursor:pointer; text-decoration:none;
  transition: background .2s, color .2s;
}
.back-btn:hover { background:rgba(255,255,255,.18); color:#fff; }
.back-btn i { font-size:10px; }
</style>
    </style>
</head>
<body class="min-h-screen py-12 px-4">
    <div class="container mx-auto max-w-3xl">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-full shadow-lg mb-4 p-2">
                <img src="<?php echo $baseUrl; ?>/<?php echo $logo; ?>" 
                    alt="BPS Logo"
                    class="w-16 h-16 object-contain"
                    onerror="this.src='<?php echo $baseUrl; ?>/assets/images/bps.png'">
            </div>
            <h1 class="text-3xl font-bold text-white">Buku Tamu</h1>
            <p class="text-indigo-100 mt-2"><?php echo htmlspecialchars($satker); ?></p>
        </div>

        <?php if ($success): ?>
            <!-- Tampilan Sukses -->
            <div class="form-container rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-teal-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        Berhasil!
                    </h2>
                </div>
                <div class="p-6 text-center">
                    <i class="fas fa-check-circle text-green-500 text-5xl mb-4"></i>
                    <p class="text-gray-700 text-lg mb-4"><?php echo $message; ?></p>
                    <a href="<?php echo $baseUrl; ?>/home.php" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>

        <?php elseif ($showShortForm && $existingVisitor): ?>
            <!-- FORM SINGKAT UNTUK TAMU LAMA (isi tujuan kunjungan saja) -->
            <div class="form-container rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <i class="fas fa-user-check"></i>
                        Selamat Datang Kembali!
                    </h2>
                    <p class="text-blue-100 text-sm mt-1">Silakan isi tujuan kunjungan Anda kali ini</p>
                </div>
                <div class="p-6">
                    <div class="bg-blue-50 rounded-xl p-4 mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($existingVisitor['nama']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($existingVisitor['nomor_telp']); ?></p>
                                <p class="text-xs text-gray-400 mt-1">Kunjungan ke-<?php echo $visitCount + 1; ?></p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="save_return">
                        <input type="hidden" name="existing_id" value="<?php echo $existingVisitor['id']; ?>">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Tujuan Kunjungan <span class="text-red-500">*</span>
                            </label>
                            <select name="tujuan_kunjungan" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                                <option value="">Pilih tujuan kunjungan</option>
                                <option value="Pelayanan Statistik">Pelayanan Statistik</option>
                                <option value="Konsultasi Data">Konsultasi Data</option>
                                <option value="Permohonan Data">Permohonan Data</option>
                                <option value="Pengaduan">Pengaduan</option>
                                <option value="Koordinasi">Koordinasi</option>
                                <option value="Studi Banding">Studi Banding</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-indigo-700 transition">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Simpan Kunjungan
                        </button>
                    </form>
                </div>
            </div>

        <?php elseif (!empty($tempName) || !empty($_POST['nama'])): ?>
            <!-- FORM LENGKAP UNTUK TAMU BARU -->
            <div class="form-container rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <i class="fas fa-user-plus"></i>
                        Tamu Baru
                    </h2>
                    <p class="text-indigo-100 text-sm mt-1">Silakan isi data lengkap Anda</p>
                </div>
                <div class="p-6">
                    <?php if ($error): ?>
                        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-xl"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="save_full">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama" required 
                                    value="<?php echo htmlspecialchars($tempName); ?>"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 transition"
                                    placeholder="Masukkan nama lengkap">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    No. Telepon / WhatsApp <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" name="nomor_telp" required
                                    value="<?php echo htmlspecialchars($tempPhone); ?>"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 transition"
                                    placeholder="0812-3456-7890">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Email
                                </label>
                                <input type="email" name="email_address"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 transition"
                                    placeholder="email@example.com">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Pekerjaan
                                </label>
                                <input type="text" name="pekerjaan"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 transition"
                                    placeholder="Pekerjaan Anda">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Asal Instansi / Perusahaan
                                </label>
                                <input type="text" name="asal_instansi"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 transition"
                                    placeholder="Nama instansi atau perusahaan">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Alamat
                                </label>
                                <textarea name="alamat" rows="2"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 transition"
                                    placeholder="Alamat lengkap"></textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Tujuan Kunjungan <span class="text-red-500">*</span>
                                </label>
                                <select name="tujuan_kunjungan" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 transition">
                                    <option value="">Pilih tujuan kunjungan</option>
                                    <option value="Pelayanan Statistik">Pelayanan Statistik</option>
                                    <option value="Konsultasi Data">Konsultasi Data</option>
                                    <option value="Permohonan Data">Permohonan Data</option>
                                    <option value="Pengaduan">Pengaduan</option>
                                    <option value="Koordinasi">Koordinasi</option>
                                    <option value="Studi Banding">Studi Banding</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4 mt-4">
                            <div class="flex items-start gap-3">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" required id="privacy" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                </div>
                                <label for="privacy" class="text-sm text-gray-600">
                                    Saya menyetujui bahwa data yang saya berikan akan digunakan untuk keperluan administrasi dan statistik.
                                    <span class="text-red-500">*</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-400 to-blue-800 p-6 text-white py-3 rounded-xl font-semibold hover:from-indigo-700 hover:to-blue-700 transition">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Buku Tamu
                        </button>
                    </form>
                </div>
            </div>

        <?php else: ?>
            <!-- FORM CEK TAMU (Nama + No HP) -->
            <div class="form-container rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-blue-400 to-blue-800 p-6 text-white px-6 py-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <i class="fas fa-search"></i>
                        Cek Kunjungan
                    </h2>
                    <p class="text-indigo-100 text-sm mt-1">Masukkan nama dan nomor telepon Anda</p>
                </div>
                <div class="p-6">
                    <?php if ($error): ?>
                        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-xl"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="check">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 transition"
                                placeholder="Masukkan nama lengkap">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                No. Telepon / WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="nomor_telp" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 transition"
                                placeholder="0812-3456-7890">
                        </div>

                        <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-400 to-blue-800 p-6 text-white py-3 rounded-xl font-semibold hover:from-indigo-700 hover:to-blue-700 transition">
                            <i class="fas fa-arrow-right mr-2"></i>
                            Lanjutkan
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Hapus session setelah digunakan -->
        <?php 
        if ($success) {
            unset($_SESSION['temp_name'], $_SESSION['temp_phone']);
        }
        ?>

        <div class="text-center mt-6 text-indigo-100 text-sm">
            <i class="fas fa-lock mr-1"></i>
            Data Anda aman dan tidak akan disalahgunakan
        </div>
          <a href="<?= $baseUrl ?>/home.php" class="back-btn">
    <i class="fas fa-chevron-left"></i> Beranda
  </a>
    </div>
</body>
</html>