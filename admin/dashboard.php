<?php
session_start();

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Load classes dengan urutan yang benar
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Agenda.php';
require_once '../classes/Video.php';
require_once '../classes/Gallery.php';
require_once '../classes/Settings.php';
require_once '../classes/Antrian.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("Koneksi database gagal");
}

// Ambil setting dari database
$settingsModel = new Settings($db);
$settings = $settingsModel->getAll();

// Gunakan nilai dari database
$satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';
$baseUrl = $settings['base_url'] ?? 'http://localhost/1310info';
$logo = $settings['logo'] ?? 'assets/images/bps.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo $satker; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s;
        }
        .content-area {
            transition: all 0.3s;
        }
        .nav-item {
            transition: all 0.3s;
        }
        .nav-item:hover {
            background-color: #1e40af;
            padding-left: 1.5rem;
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 bg-blue-800 text-white flex flex-col shadow-lg">
            <div class="p-4 border-b border-blue-700">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center overflow-hidden">
                        <img src="../<?php echo $logo; ?>" alt="Logo" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h2 class="font-bold text-sm">Admin Panel</h2>
                        <p class="text-xs text-blue-200"><?php echo $satker; ?></p>
                    </div>
                </div>
            </div>
            
            <nav class="flex-1 mt-6">
                <a href="#" onclick="loadContent('dashboard_content.php'); return false;" 
                   class="nav-item flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-700 transition">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Dashboard</span>
                </a>
                <!-- Tambahkan di sidebar -->
                <a href="#" onclick="loadContent('visitors_ajax.php'); return false;" 
                class="nav-item flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-700 transition">
                    <i class="fas fa-users w-5"></i>
                    <span>Data Tamu</span>
                </a>
                <a href="#" onclick="loadContent('buku_tamu_ajax.php'); return false;" 
                class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-all duration-200 group">
                    <i class="fas fa-book-open w-5 h-5"></i>
                    <span class="font-medium">Buku Tamu</span>
                </a>
                <a href="#" onclick="loadContent('feedback_stats.php'); return false;" 
                class="nav-item flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-700 transition">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>Statistik Feedback</span>
                </a>
                <a href="#" onclick="loadContent('agenda_ajax.php'); return false;" 
                   class="nav-item flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-700 transition">
                    <i class="fas fa-calendar-alt w-5"></i>
                    <span>Kelola Agenda</span>
                </a>
                <a href="#" onclick="loadContent('gallery_ajax.php'); return false;" 
                   class="nav-item flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-700 transition">
                    <i class="fas fa-images w-5"></i>
                    <span>Kelola Gallery</span>
                </a>
                <a href="#" onclick="loadContent('video_ajax.php'); return false;" 
                   class="nav-item flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-700 transition">
                    <i class="fas fa-video w-5"></i>
                    <span>Kelola Video</span>
                </a>
                <a href="#" onclick="loadContent('settings.php'); return false;" 
                   class="nav-item flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-700 transition">
                    <i class="fas fa-cog w-5"></i>
                    <span>Pengaturan</span>
                </a>

                <a href="#" onclick="loadContent('admin_ajax.php'); return false;" 
                class="nav-item flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-700 transition">
                    <i class="fas fa-users-cog w-5"></i>
                    <span>Kelola Admin</span>
                </a>
            </nav>
            
            <div class="p-4 border-t border-blue-700">
                <a href="logout.php" class="flex items-center gap-3 text-blue-100 hover:text-white transition">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-800" id="page-title">Dashboard</h1>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-600" id="datetime"></span>
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </header>
            
            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto p-6" id="main-content">
                <div class="fade-in">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="p-3 bg-blue-100 rounded-full">
                                    <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-gray-500 text-sm">Total Agenda</p>
                                    <p class="text-2xl font-bold" id="total-agenda">0</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="p-3 bg-green-100 rounded-full">
                                    <i class="fas fa-images text-green-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-gray-500 text-sm">Total Gallery</p>
                                    <p class="text-2xl font-bold" id="total-gallery">0</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="p-3 bg-red-100 rounded-full">
                                    <i class="fas fa-video text-red-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-gray-500 text-sm">Total Video</p>
                                    <p class="text-2xl font-bold" id="total-video">0</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center">
                                <div class="p-3 bg-purple-100 rounded-full">
                                    <i class="fas fa-users text-purple-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-gray-500 text-sm">Total Tamu</p>
                                    <p class="text-2xl font-bold" id="total-tamu">0</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold mb-4">Welcome to Admin Panel</h2>
                        <p class="text-gray-600">Selamat datang di panel admin BPS Kabupaten Solok Selatan.</p>
                        <p class="text-gray-600 mt-2">Anda dapat mengelola:</p>
                        <ul class="list-disc list-inside mt-2 text-gray-600">
                            <li>Agenda kegiatan</li>
                            <li>Gallery gambar untuk slider</li>
                            <li>Video dari berbagai platform (YouTube, Instagram, TikTok, Facebook)</li>
                            <li>Pengaturan sistem (nama instansi, logo, dll)</li>
                        </ul>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div id="loading" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 flex items-center gap-3">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
            <span>Loading...</span>
        </div>
    </div>
    
    <script>
        // Update datetime
        function updateDateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
            document.getElementById('datetime').textContent = now.toLocaleDateString('id-ID', options);
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);
        
        function loadContent(page) {
            $('#loading').removeClass('hidden');
            
            $.ajax({
                url: page,
                type: 'GET',
                success: function(response) {
                    $('#main-content').html(response);
                    $('#loading').addClass('hidden');
                    
                    // Update page title based on page
                    let title = 'Dashboard';
                    if (page.includes('agenda')) title = 'Kelola Agenda';
                    else if (page.includes('gallery')) title = 'Kelola Gallery';
                    else if (page.includes('video')) title = 'Kelola Video';
                    else if (page.includes('setting')) title = 'Pengaturan';
                    
                    document.getElementById('page-title').textContent = title;
                },
                error: function(xhr, status, error) {
                    $('#main-content').html('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Error loading content: ' + error + '</div>');
                    $('#loading').addClass('hidden');
                }
            });
        }
        
        // Load dashboard stats
        function loadStats() {
            $.ajax({
                url: 'get_stats.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#total-agenda').text(data.total_agenda || 0);
                    $('#total-gallery').text(data.total_gallery || 0);
                    $('#total-video').text(data.total_video || 0);
                    $('#total-tamu').text(data.total_tamu || 0);
                },
                error: function() {
                    console.log('Error loading stats');
                }
            });
        }
        
        loadStats();
        setInterval(loadStats, 30000);
    </script>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>