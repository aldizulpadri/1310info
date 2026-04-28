<?php
session_start();

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Settings.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("Koneksi database gagal");
}

$settingsModel = new Settings($db);
$message = '';
$error = '';

// Proses update setting
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    $success = true;
    
    // Update base_url
    if (isset($_POST['base_url'])) {
        if (!$settingsModel->set('base_url', trim($_POST['base_url']))) {
            $success = false;
            $error = "Gagal menyimpan base_url";
        }
    }
    
    // Update satker
    if (isset($_POST['satker'])) {
        if (!$settingsModel->set('satker', trim($_POST['satker']))) {
            $success = false;
            $error = "Gagal menyimpan satker";
        }
    }
    
    // Update site_name
    if (isset($_POST['site_name'])) {
        if (!$settingsModel->set('site_name', trim($_POST['site_name']))) {
            $success = false;
            $error = "Gagal menyimpan site_name";
        }
    }
    
    // Update csv_url
    if (isset($_POST['csv_url'])) {
        if (!$settingsModel->set('csv_url', trim($_POST['csv_url']))) {
            $success = false;
            $error = "Gagal menyimpan csv_url";
        }
    }
    
    // Update footer_text
    if (isset($_POST['footer_text'])) {
        if (!$settingsModel->set('footer_text', trim($_POST['footer_text']))) {
            $success = false;
            $error = "Gagal menyimpan footer_text";
        }
    }
    
    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/settings/';
        if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'svg'])) {
            $new_name = 'logo_' . time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $upload_dir . $new_name)) {
                $settingsModel->set('logo', 'uploads/settings/' . $new_name);
            }
        }
    }
    
    // Handle favicon upload
    if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/settings/';
        if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $ext = strtolower(pathinfo($_FILES['favicon']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'ico', 'svg'])) {
            $new_name = 'favicon_' . time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['favicon']['tmp_name'], $upload_dir . $new_name)) {
                $settingsModel->set('favicon', 'uploads/settings/' . $new_name);
            }
        }
    }
    
    if ($success) {
        $message = "Pengaturan berhasil disimpan!";
        header("Location: settings.php?success=1");
        exit();
    } elseif (empty($error)) {
        $error = "Tidak ada data yang disimpan";
    }
}

// Ambil semua setting
$settings = $settingsModel->getAll();

$current_satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';
$current_site_name = $settings['site_name'] ?? 'BPS Kab Solok Selatan';
$current_base_url = $settings['base_url'] ?? 'http://localhost/1310info';
$current_csv_url = $settings['csv_url'] ?? '';
$current_logo = $settings['logo'] ?? 'assets/images/bps.png';
$current_favicon = $settings['favicon'] ?? 'assets/images/bps.png';
$current_footer_text = $settings['footer_text'] ?? '© 2024 BPS Kab Solok Selatan. All rights reserved.';

if (isset($_GET['success'])) {
    $message = "Pengaturan berhasil disimpan!";
    // Refresh data setelah redirect
    $settings = $settingsModel->getAll();
    $current_base_url = $settings['base_url'] ?? 'http://localhost/1310info';
    $current_satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - BPS Solok Selatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <div class="max-w-4xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-cog text-blue-600"></i>
                    Pengaturan Sistem
                </h1>
                <p class="text-gray-600 mt-1">Kelola konfigurasi website BPS Solok Selatan</p>
            </div>
            
            <?php if ($message): ?>
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    <i class="fas fa-check-circle mr-2"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">
                        <i class="fas fa-globe text-blue-500 mr-2"></i> Konfigurasi Umum
                    </h2>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Satuan Kerja (SATKER)</label>
                        <input type="text" name="satker" value="<?php echo htmlspecialchars($current_satker); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Situs</label>
                        <input type="text" name="site_name" value="<?php echo htmlspecialchars($current_site_name); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Base URL</label>
                        <input type="text" name="base_url" value="<?php echo htmlspecialchars($current_base_url); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <p class="text-xs text-gray-500 mt-1">Contoh: http://localhost/1310info atau http://192.168.1.100/1310info</p>
                    </div>
                    
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 mt-6 pb-2 border-b">
                        <i class="fas fa-table text-green-500 mr-2"></i> Google Sheet
                    </h2>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">URL CSV</label>
                        <input type="text" name="csv_url" value="<?php echo htmlspecialchars($current_csv_url); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                    
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 mt-6 pb-2 border-b">
                        <i class="fas fa-palette text-yellow-500 mr-2"></i> Footer
                    </h2>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Teks Footer</label>
                        <input type="text" name="footer_text" value="<?php echo htmlspecialchars($current_footer_text); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                
                <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                    <button type="button" onclick="window.location.href='dashboard.php'" 
                            class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                        Batal
                    </button>
                    <button type="submit" name="update_settings" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
            
            <!-- Current Values -->
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <h3 class="font-semibold mb-2">Nilai Saat Ini di Database:</h3>
                <table class="w-full text-sm">
                    <tr><td class="py-1">SATKER:</td><td><strong><?php echo htmlspecialchars($current_satker); ?></strong></td></tr>
                    <tr><td class="py-1">BASE_URL:</td><td><strong><?php echo htmlspecialchars($current_base_url); ?></strong></td></tr>
                    <tr><td class="py-1">CSV_URL:</td><td class="break-all"><strong><?php echo htmlspecialchars($current_csv_url); ?></strong></td></tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>