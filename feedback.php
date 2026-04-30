<?php
// File: feedback.php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'classes/Database.php';
require_once 'classes/BaseModel.php';
require_once 'classes/Settings.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("Koneksi database gagal");
}

$settingsModel = new Settings($db);
$settings = $settingsModel->getAll();

$satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';
$baseUrl = $settings['base_url'] ?? 'http://localhost/1310info';

$kode = $_GET['kode'] ?? $_POST['kode'] ?? '';
$error = '';
$success = '';
$visitor_data = null;

// Fungsi untuk cek apakah feedback sudah diisi
function isFeedbackFilled($db, $kode) {
    if (empty($kode)) return false;
    $stmt = $db->prepare("SELECT id FROM feedback WHERE nomor_antrian = ?");
    $stmt->bind_param("s", $kode);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}

// Cek kode valid dari tabel qr_codes
if (!empty($kode)) {
    $stmt = $db->prepare("SELECT * FROM qr_codes WHERE nomor_antrian = ?");
    $stmt->bind_param("s", $kode);
    $stmt->execute();
    $result = $stmt->get_result();
    $visitor_data = $result->fetch_assoc();
    
    if (!$visitor_data) {
        $error = 'Kode tidak valid. Silakan periksa kembali link Anda.';
    } elseif (isFeedbackFilled($db, $kode)) {
        $error = 'Anda sudah mengisi feedback sebelumnya. Terima kasih!';
    }
}

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    $kode = $_POST['kode'] ?? '';
    $feedback_type = $_POST['feedback_type'] ?? '';
    $feedback_text = $_POST['feedback_text'] ?? '';
    
    if (empty($kode)) {
        $error = 'Kode tidak valid.';
    } elseif (isFeedbackFilled($db, $kode)) {
        $error = 'Anda sudah mengisi feedback sebelumnya. Terima kasih!';
    } else {
        // Cek kode valid
        $stmt = $db->prepare("SELECT * FROM qr_codes WHERE nomor_antrian = ?");
        $stmt->bind_param("s", $kode);
        $stmt->execute();
        $visitor = $stmt->get_result()->fetch_assoc();
        
        if ($visitor) {
            // Simpan feedback
            $stmt = $db->prepare("
                INSERT INTO feedback (qr_code, nomor_antrian, visitor_name, visitor_phone, feedback_type, feedback_text, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->bind_param(
                "ssssss",
                $kode,
                $kode,
                $visitor['visitor_name'],
                $visitor['visitor_phone'],
                $feedback_type,
                $feedback_text
            );
            
            if ($stmt->execute()) {
                $success = 'Terima kasih atas feedback Anda! 🙏';
                $visitor_data = null;
            } else {
                $error = 'Gagal menyimpan feedback. Silakan coba lagi.';
            }
        } else {
            $error = 'Kode tidak valid.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - <?php echo htmlspecialchars($satker ?? 'BPS Kab Solok Selatan'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
        .feedback-icon {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .feedback-icon:hover {
            transform: translateY(-5px);
        }
        .feedback-icon.selected {
            transform: translateY(-5px);
            border-width: 2px;
        }
        .feedback-senang.selected { border-color: #22c55e; background: linear-gradient(135deg, #f0fdf4, #dcfce7); }
        .feedback-biasa.selected { border-color: #eab308; background: linear-gradient(135deg, #fefce8, #fef08a); }
        .feedback-sedih.selected { border-color: #ef4444; background: linear-gradient(135deg, #fef2f2, #fee2e2); }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        
        <?php if ($success): ?>
            <!-- Tampilan Sukses -->
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-4 text-center shadow-md">
                <i class="fas fa-check-circle text-5xl mb-3"></i>
                <p class="font-semibold text-lg"><?php echo htmlspecialchars($success); ?></p>
            </div>
            <div class="text-center mt-6">
                <a href="<?php echo htmlspecialchars($baseUrl); ?>/home.php" class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-home"></i>
                    Kembali ke Beranda
                </a>
            </div>
            
        <?php elseif ($error): ?>
            <!-- Tampilan Error -->
            <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl mb-4 shadow-md text-center">
                <i class="fas fa-exclamation-triangle text-4xl mb-2"></i>
                <p><?php echo htmlspecialchars($error); ?></p>
            </div>
            <div class="text-center mt-6">
                <a href="<?php echo htmlspecialchars($baseUrl); ?>" class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-home"></i>
                    Kembali ke Beranda
                </a>
            </div>
            
        <?php elseif ($visitor_data && !empty($visitor_data['visitor_name'])): ?>
            <!-- Form Feedback -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 text-center">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-smile-wink text-blue-600 text-4xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Halo, <?php echo htmlspecialchars($visitor_data['visitor_name']); ?>!</h2>
                    <p class="text-blue-100 text-sm mt-1">Terima kasih telah berkunjung</p>
                    <p class="text-blue-200 text-xs mt-2">Kode Antrian: <?php echo htmlspecialchars($kode); ?></p>
                </div>
                
                <form method="POST" class="p-6">
                    <input type="hidden" name="kode" value="<?php echo htmlspecialchars($kode); ?>">
                    
                    <div class="mb-8">
                        <label class="block text-gray-700 font-semibold mb-6 text-center text-xl">
                            Bagaimana pengalaman Anda hari ini?
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Senang -->
                            <div class="feedback-icon feedback-senang text-center p-5 rounded-xl border-2 border-gray-200 cursor-pointer transition-all" data-value="senang">
                                <i class="far fa-smile-wink text-7xl text-green-500 mb-2"></i>
                                <p class="font-semibold text-gray-700 text-lg">Senang</p>
                                <p class="text-xs text-gray-500 mt-1">Pelayanan memuaskan</p>
                            </div>
                            <!-- Biasa -->
                            <div class="feedback-icon feedback-biasa text-center p-5 rounded-xl border-2 border-gray-200 cursor-pointer transition-all" data-value="biasa">
                                <i class="far fa-meh text-7xl text-yellow-500 mb-2"></i>
                                <p class="font-semibold text-gray-700 text-lg">Biasa</p>
                                <p class="text-xs text-gray-500 mt-1">Cukup memuaskan</p>
                            </div>
                            <!-- Tidak Puas -->
                            <div class="feedback-icon feedback-sedih text-center p-5 rounded-xl border-2 border-gray-200 cursor-pointer transition-all" data-value="sedih">
                                <i class="far fa-frown text-7xl text-red-500 mb-2"></i>
                                <p class="font-semibold text-gray-700 text-lg">Tidak Puas</p>
                                <p class="text-xs text-gray-500 mt-1">Perlu perbaikan</p>
                            </div>
                        </div>
                        <input type="hidden" name="feedback_type" id="feedback_type" required>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-comment mr-2 text-blue-500"></i>
                            Kritik / Saran (Opsional)
                        </label>
                        <textarea name="feedback_text" rows="4" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                  placeholder="Tuliskan kritik atau saran Anda untuk meningkatkan pelayanan kami..."></textarea>
                    </div>
                    
                    <button type="submit" name="submit_feedback" 
                            class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-indigo-700 transition shadow-md text-lg">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Kirim Feedback
                    </button>
                </form>
            </div>
            
            <div class="text-center mt-4 text-xs text-gray-500">
                <i class="fas fa-lock mr-1"></i>
                Feedback Anda akan kami rahasiakan dan hanya digunakan untuk peningkatan pelayanan
            </div>
            
        <?php elseif (empty($kode)): ?>
            <!-- Tampilan awal jika tidak ada parameter -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden text-center p-8">
                <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-link text-blue-500 text-5xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Link Tidak Valid</h2>
                <p class="text-gray-500 mt-2">Silakan gunakan link yang telah dikirimkan via WhatsApp</p>
                <div class="mt-6">
                    <a href="<?php echo htmlspecialchars($baseUrl); ?>/home.php" class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-home"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Kode tidak ditemukan di database -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden text-center p-8">
                <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-qrcode text-red-500 text-5xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Kode Tidak Ditemukan</h2>
                <p class="text-gray-500 mt-2">Kode yang Anda gunakan tidak valid atau sudah kadaluarsa.</p>
                <div class="mt-6">
                    <a href="<?php echo htmlspecialchars($baseUrl); ?>/home.php" class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-home"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Pilih feedback icon
        const icons = document.querySelectorAll('.feedback-icon');
        if (icons.length > 0) {
            icons.forEach(icon => {
                icon.addEventListener('click', function() {
                    icons.forEach(i => {
                        i.classList.remove('selected');
                    });
                    this.classList.add('selected');
                    const feedbackType = document.getElementById('feedback_type');
                    if (feedbackType) {
                        feedbackType.value = this.getAttribute('data-value');
                    }
                });
            });
        }
    </script>
</body>
</html>