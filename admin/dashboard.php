<?php
session_start();

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Load classes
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

// Cek apakah ada parameter tab untuk PST
$initialPage = 'dashboard_content.php';
if (isset($_GET['tab']) && $_GET['tab'] == 'pst') {
    $initialPage = 'pst_ajax.php?tab=dashboard';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo $satker; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/dash.css">
    <style>
        /* Sidebar styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 280px;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar.collapsed {
            width: 80px;
        }
        .sidebar.collapsed .nav-label,
        .sidebar.collapsed .logo-text {
            display: none;
        }
        .sidebar.collapsed .nav-item {
            justify-content: center;
            padding: 12px;
        }
        .sidebar.collapsed .nav-item i {
            margin-right: 0;
        }
        .main-content {
            margin-left: 280px;
            transition: all 0.3s ease;
            min-height: 100vh;
            background: #f3f4f6;
        }
        .main-content.collapsed {
            margin-left: 80px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            transition: all 0.3s;
            border-radius: 12px;
            margin: 4px 12px;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .nav-item i {
            width: 24px;
            margin-right: 12px;
            font-size: 18px;
        }
        .toggle-sidebar {
            cursor: pointer;
            transition: transform 0.3s;
        }
        .toggle-sidebar:hover {
            transform: scale(1.1);
        }
        .loading-modern {
            width: 40px;
            height: 40px;
            border: 3px solid #e5e7eb;
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar expanded" id="sidebar">
    <div class="p-6 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="avatar-modern rounded-full">
                <img src="<?= $baseUrl . '/' . htmlspecialchars($logo, ENT_QUOTES, 'UTF-8') ?>" alt="Logo" class="w-10 h-10 rounded-full object-cover">
            </div>
            <div class="logo-text">
                <h2 class="font-bold text-white text-lg">Admin Panel</h2>
                <p class="text-xs text-white/50"><?php echo substr($satker, 0, 30); ?>...</p>
            </div>
        </div>
    </div>
    
    <nav class="flex-1 mt-4">
        <div class="px-3 mb-3">
            <p class="text-white/30 text-xs uppercase px-3 mb-2">Main</p>
            <a href="#" onclick="loadContent('dashboard_content.php'); return false;" class="nav-item">
                <i class="fas fa-tachometer-alt"></i>
                <span class="nav-label">Dashboard</span>
            </a>
        </div>
        
        <div class="px-3 mb-3">
            <p class="text-white/30 text-xs uppercase px-3 mb-2">Data Management</p>
            <a href="#" onclick="loadContent('visitors_ajax.php'); return false;" class="nav-item">
                <i class="fas fa-users"></i><span class="nav-label">Data Tamu</span>
            </a>
            <a href="#" onclick="loadContent('buku_tamu_ajax.php'); return false;" class="nav-item">
                <i class="fas fa-book-open"></i><span class="nav-label">Buku Tamu</span>
            </a>
            <a href="#" onclick="loadContent('feedback_stats.php'); return false;" class="nav-item">
                <i class="fas fa-chart-bar"></i><span class="nav-label">Statistik Feedback</span>
            </a>
            <a href="#" onclick="loadContent('pst_ajax.php'); return false;" class="nav-item">
                <i class="fas fa-headset"></i><span class="nav-label">PST</span>
            </a>
        </div>
        
        <div class="px-3 mb-3">
            <p class="text-white/30 text-xs uppercase px-3 mb-2">Content Management</p>
            <a href="#" onclick="loadContent('agenda_ajax.php'); return false;" class="nav-item">
                <i class="fas fa-calendar-alt"></i><span class="nav-label">Agenda</span>
            </a>
            <a href="#" onclick="loadContent('gallery_ajax.php'); return false;" class="nav-item">
                <i class="fas fa-images"></i><span class="nav-label">Kelola Gallery</span>
            </a>
            <a href="#" onclick="loadContent('video_ajax.php'); return false;" class="nav-item">
                <i class="fas fa-video"></i><span class="nav-label">Kelola Video</span>
            </a>
        </div>
        
        <div class="px-3 mb-3">
            <p class="text-white/30 text-xs uppercase px-3 mb-2">System</p>
            <a href="#" onclick="loadContent('settings.php'); return false;" class="nav-item">
                <i class="fas fa-cog"></i><span class="nav-label">Pengaturan</span>
            </a>
            <a href="#" onclick="loadContent('admin_ajax.php'); return false;" class="nav-item">
                <i class="fas fa-users-cog"></i><span class="nav-label">Kelola Admin</span>
            </a>
        </div>
    </nav>
    
    <div class="p-4 border-t border-white/10 mt-auto">
        <a href="logout.php" class="nav-item">
            <i class="fas fa-sign-out-alt"></i>
            <span class="nav-label">Logout</span>
        </a>
    </div>
</div>

<!-- Main Content -->
<div class="main-content expanded" id="mainContent">
    <main class="p-8" id="main-content">
        <div class="fade-in" id="dynamic-content">
            <!-- Content akan dimuat di sini -->
            <div class="flex items-center justify-center h-64">
                <div class="loading-modern"></div>
                <span class="ml-3 text-gray-500">Memuat...</span>
            </div>
        </div>
    </main>
</div>

<!-- Loading Overlay -->
<div id="loading" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl p-8 flex flex-col items-center gap-4 shadow-2xl">
        <div class="loading-modern"></div>
        <span class="text-gray-600 font-medium">Loading...</span>
    </div>
</div>

<script>
    let isSidebarExpanded = true;
    let isLoading = false;
    
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        
        if (isSidebarExpanded) {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('collapsed');
            isSidebarExpanded = false;
            localStorage.setItem('sidebarState', 'collapsed');
        } else {
            sidebar.classList.remove('collapsed');
            mainContent.classList.remove('collapsed');
            isSidebarExpanded = true;
            localStorage.setItem('sidebarState', 'expanded');
        }
    }
    
    const savedState = localStorage.getItem('sidebarState');
    if (savedState === 'collapsed') {
        toggleSidebar();
    }
    
    function loadContent(pageUrl) {
        if (isLoading) return;
        isLoading = true;
        $('#loading').removeClass('hidden');
        
        $.ajax({
            url: pageUrl,
            type: 'GET',
            success: function(response) {
                $('#dynamic-content').html(response);
                $('#loading').addClass('hidden');
                isLoading = false;
                window.scrollTo(0, 0);
            },
            error: function(xhr, status, error) {
                $('#dynamic-content').html('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Error: ' + error + '</div>');
                $('#loading').addClass('hidden');
                isLoading = false;
            }
        });
    }
    
    // Load initial content
    loadContent('dashboard_content.php');
</script>
</body>
</html>