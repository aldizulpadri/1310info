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
$logo = $settings['logo'] ?? 'assets/images/bps.png';

$message = '';
$error = '';
$success = false;

// Proses submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    // Validasi required field
    if (empty($_POST['nama'])) {
        $error = "Nama lengkap wajib diisi";
    } else {
        $data = [
            'timestamp' => date('Y-m-d H:i:s'),
            'email_address' => $_POST['email_address'] ?? '',
            'nama' => $_POST['nama'],
            'alamat' => $_POST['alamat'] ?? '',
            'pekerjaan' => $_POST['pekerjaan'] ?? '',
            'asal_instansi' => $_POST['asal_instansi'] ?? '',
            'tujuan_kunjungan' => $_POST['tujuan_kunjungan'] ?? '',
            'nomor_telp' => $_POST['nomor_telp'] ?? ''
        ];
        
        if ($bukuTamu->create($data)) {
            $success = true;
            $message = "Terima kasih! Data Anda telah tersimpan.";
        } else {
            $error = "Gagal menyimpan data. Silakan coba lagi.";
        }
    }
}
$favicon = !empty($settings['favicon']) ? $settings['favicon'] : 'assets/images/bps.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - <?php echo htmlspecialchars($satker); ?></title>
    <link rel="icon" href="<?php echo $baseUrl; ?>/<?php echo $favicon; ?>" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        input:focus, textarea:focus, select:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }
    </style>
</head>
<body class="min-h-screen py-12 px-4">
    <div class="container mx-auto max-w-3xl">
        <!-- Header -->
        <!-- Ganti bagian header dengan ini -->
<div class="text-center mb-8">
    <?php if (file_exists($logo)): ?>
        <img src="<?php echo $logo; ?>" alt="Logo" class="w-24 h-24 mx-auto mb-4 rounded-full shadow-lg object-cover">
    <?php else: ?>
        <div class="inline-block p-4 bg-white rounded-full shadow-lg mb-4">
            <i class="fas fa-book-open text-4xl text-indigo-600"></i>
        </div>
    <?php endif; ?>
    <!-- <h1 class="text-3xl font-bold text-white">Buku Tamu</h1> -->
    <p class="text-indigo-100 mt-2"><?php echo htmlspecialchars($satker); ?></p>
</div>

        <!-- Form Container -->
        <div class="form-container rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                    <i class="fas fa-pen-alt"></i>
                    Isi Buku Tamu
                </h2>
                <p class="text-indigo-100 text-sm mt-1">Silakan isi data Anda dengan lengkap</p>
            </div>

            <div class="p-6">
                <!-- Alert Message -->
                <?php if ($success): ?>
                    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl flex items-start gap-3">
                        <i class="fas fa-check-circle text-xl mt-0.5"></i>
                        <div>
                            <p class="font-semibold"><?php echo $message; ?></p>
                            <p class="text-sm mt-1">Terima kasih telah berkunjung!</p>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <a href="<?php echo $baseUrl; ?>" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                            <i class="fas fa-home"></i> Kembali ke Beranda
                        </a>
                    </div>
                <?php else: ?>
                    <?php if ($error): ?>
                        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl flex items-start gap-3">
                            <i class="fas fa-exclamation-circle text-xl mt-0.5"></i>
                            <div><?php echo $error; ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                    placeholder="Masukkan nama lengkap">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Email
                                </label>
                                <input type="email" name="email_address"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                    placeholder="email@example.com">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    No. Telepon / WhatsApp
                                </label>
                                <input type="tel" name="nomor_telp"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                    placeholder="0812-3456-7890">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Pekerjaan
                                </label>
                                <input type="text" name="pekerjaan"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                    placeholder="Pekerjaan Anda">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Asal Instansi / Perusahaan
                                </label>
                                <input type="text" name="asal_instansi"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                    placeholder="Nama instansi atau perusahaan">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Alamat
                                </label>
                                <textarea name="alamat" rows="2"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                    placeholder="Alamat lengkap"></textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Tujuan Kunjungan
                                </label>
                                <select name="tujuan_kunjungan"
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

                        <button type="submit" name="submit"
                            class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transition shadow-md transform hover:scale-[1.02]">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Kirim Buku Tamu
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="text-center mt-6 text-indigo-100 text-sm">
            <i class="fas fa-lock mr-1"></i>
            Data Anda aman dan tidak akan disalahgunakan
        </div>
    </div>
</body>
</html>