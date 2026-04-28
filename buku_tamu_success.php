<?php
// File: buku_tamu_success.php
require_once 'classes/Settings.php';
require_once 'classes/Database.php';

$database = new Database();
$db = $database->getConnection();
$settingsModel = new Settings($db);
$settings = $settingsModel->getAll();

$satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';
$baseUrl = $settings['base_url'] ?? 'http://localhost/1310info';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih - <?php echo htmlspecialchars($satker); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-green-500 to-teal-600 min-h-screen flex items-center justify-center">
    <div class="text-center text-white p-8">
        <div class="bg-white/20 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check-circle text-5xl text-white"></i>
        </div>
        <h1 class="text-3xl font-bold mb-2">Terima Kasih!</h1>
        <p class="text-lg mb-6">Data Anda telah tersimpan</p>
        <a href="<?php echo $baseUrl; ?>" class="inline-flex items-center gap-2 bg-white text-green-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            <i class="fas fa-home"></i> Kembali ke Beranda
        </a>
    </div>
</body>
</html>