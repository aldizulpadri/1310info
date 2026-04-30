<?php
require_once 'config/config.php';
require_once 'classes/Database.php';
require_once 'classes/BaseModel.php';
require_once 'classes/Agenda.php';
require_once 'classes/Gallery.php';
require_once 'classes/Video.php';
require_once 'classes/Settings.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("Koneksi database gagal");
}

// Ambil semua setting dari database
$settingsModel = new Settings($db);
$settings = $settingsModel->getAll();

// Gunakan nilai dari database, fallback ke default jika belum ada
$satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';
$baseUrl = rtrim($settings['base_url'] ?? 'http://localhost/1310info', '/');
$siteName = $settings['site_name'] ?? $satker;
$footerText = $settings['footer_text'] ?? '© 2024 BPS Kab Solok Selatan. All rights reserved.';
$logo = !empty($settings['logo']) ? $settings['logo'] : 'assets/images/bps.png';
$favicon = !empty($settings['favicon']) ? $settings['favicon'] : 'assets/images/bps.png';
$csv_url = $settings['csv_url'] ?? '';

// Ambil data dari Google Spreadsheet menggunakan URL dari database
$jumlah_data = 0;
if (!empty($csv_url)) {
    $context = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => true]]);
    $data = @file_get_contents($csv_url, false, $context);
    if ($data !== false && strlen(trim($data)) > 0) {
        $rows = array_map('str_getcsv', explode("\n", trim($data)));
        $jumlah_data = max(0, count($rows) - 1);
    }
}

// Ambil data agenda, gallery, video
$agenda = new Agenda($db);
$todayAgenda = $agenda->getTodayAndTomorrowAgenda();

$gallery = new Gallery($db);
$sliderImages = $gallery->getForSlider(5);

$video = new Video($db);
$activeVideo = $video->getActiveVideo();

$defaultVideoId = "8MVPco3T4YM";
$videoId = $defaultVideoId;

if ($activeVideo) {
    if (isset($activeVideo['youtube_id']) && !empty($activeVideo['youtube_id'])) {
        $videoId = $activeVideo['youtube_id'];
    } elseif (isset($activeVideo['platform']) && $activeVideo['platform'] === 'youtube') {
        if (isset($activeVideo['video_url'])) {
            preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/', $activeVideo['video_url'], $matches);
            $videoId = $matches[1] ?? $defaultVideoId;
        }
    }
}

$embedCode = ($activeVideo && !empty($activeVideo['embed_code'])) ? $activeVideo['embed_code'] : null;
$useIframe = ($activeVideo && isset($activeVideo['platform']) && $activeVideo['platform'] === 'youtube') || !$embedCode;

// Kelompokkan agenda berdasarkan tanggal
$agendaByDate = [];
foreach ($todayAgenda as $item) {
    $date = $item['event_date'];
    if (!isset($agendaByDate[$date])) {
        $agendaByDate[$date] = [];
    }
    $agendaByDate[$date][] = $item;
}

$platformIconMap = [
    'youtube' => ['class' => 'fab fa-youtube', 'color' => 'text-red-500'],
    'instagram' => ['class' => 'fab fa-instagram', 'color' => 'text-pink-500'],
    'facebook' => ['class' => 'fab fa-facebook', 'color' => 'text-blue-600'],
    'tiktok' => ['class' => 'fab fa-tiktok', 'color' => 'text-gray-800'],
    'twitter' => ['class' => 'fab fa-twitter', 'color' => 'text-sky-500'],
    'vimeo' => ['class' => 'fab fa-vimeo', 'color' => 'text-indigo-500'],
];
$platform = $activeVideo['platform'] ?? 'other';
$platformIcon = $platformIconMap[$platform] ?? ['class' => 'fas fa-video', 'color' => 'text-gray-500'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link rel="icon" href="<?php echo $baseUrl; ?>/<?php echo $favicon; ?>" type="image/x-icon">
    <title>Home <?php echo $satker; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #e2e8f0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: #3b82f6; border-radius: 10px; }
        
        /* Header Styles - Gradient Baru */
        .header {
            background: linear-gradient(135deg, #4875f3, #3b82f6);
            padding: 16px 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .logo {
            width: 55px;
            height: 55px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .logo img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }
        
        .clock-container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            border-radius: 12px;
            padding: 8px 18px;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        .right-logos {
            display: flex;
            gap: 12px;
        }
        
        .logoppid {
            width: 55px;
            height: 55px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .logoppid:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }
        
        .logoppid img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }
        
        /* Swiper Styles */
        .swiper-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        }
        
        .swiper-slide {
            position: relative;
        }
        
        .swiper-slide img {
            width: 100%;
            height: auto;
            aspect-ratio: 16/9;
            object-fit: cover;
        }
        
        .slide-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: white;
        }
        
        .slide-caption h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .slide-caption p {
            font-size: 0.85rem;
            opacity: 0.9;
        }
        
        /* Main Content */
        .main-content {
            padding: 24px;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }
        
        /* Card Styles Umum */
        .card-swiper,
        .video-card,
        .queue-card,
        .visitor-card,
        .agenda-card {
            animation: fadeInUp 0.5s ease forwards;
        }
        
        .card-swiper { animation-delay: 0s; }
        .video-card { animation-delay: 0.1s; }
        .queue-card { animation-delay: 0.2s; }
        .visitor-card { animation-delay: 0.3s; }
        .agenda-card { animation-delay: 0.4s; }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Video Card */
        .video-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .video-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.15);
        }
        
        .video-header {
            background: linear-gradient(135deg, #4875f3, #3b82f6);
            padding: 14px 20px;
            color: white;
        }
        
        .embed-wrapper {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }
        
        .embed-wrapper iframe,
        .embed-wrapper > div {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        
        /* Queue Card */
        .queue-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .queue-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.15);
        }
        
        .queue-header {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            padding: 14px 20px;
            color: white;
        }
        
        .queue-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 20px;
        }
        
        .stat-card {
            text-align: center;
            padding: 18px 10px;
            border-radius: 16px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
        }
        
        .stat-waiting {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border: 1px solid #f59e0b;
        }
        
        .stat-processing {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            border: 1px solid #3b82f6;
        }
        
        .stat-completed {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            border: 1px solid #10b981;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 22px;
        }
        
        .stat-waiting .stat-icon {
            background: #f59e0b;
            color: white;
        }
        
        .stat-processing .stat-icon {
            background: #3b82f6;
            color: white;
        }
        
        .stat-completed .stat-icon {
            background: #10b981;
            color: white;
        }
        
        .stat-label {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }
        
        .stat-waiting .stat-label { color: #d97706; }
        .stat-processing .stat-label { color: #2563eb; }
        .stat-completed .stat-label { color: #059669; }
        
        .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
        }
        
        .stat-waiting .stat-value { color: #d97706; }
        .stat-processing .stat-value { color: #2563eb; }
        .stat-completed .stat-value { color: #059669; }
        
        /* Visitor Card */
        .visitor-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .visitor-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.15);
        }
        
        .visitor-header {
            background: linear-gradient(135deg, #26dc35, #44ef77);
            padding: 14px 20px;
            color: white;
        }
        
        .visitor-content {
            padding: 24px;
            text-align: center;
            background: linear-gradient(135deg, #f4fef2, #e2feea);
        }
        
        .visitor-number {
            font-size: 3rem;
            font-weight: 800;
            color: #26dc35;
            margin: 10px 0;
        }
        
        .visitor-label {
            font-size: 0.85rem;
            color: #1b9925;
            font-weight: 500;
        }
        
        .visitor-icon {
            width: 64px;
            height: 64px;
            background: #26dc5d;
            border-radius: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        
        .visitor-icon i {
            font-size: 28px;
            color: white;
        }
        
        /* Agenda Card */
        .agenda-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }
        
        .agenda-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.15);
        }
        
        .agenda-header {
            background: linear-gradient(135deg, #5c78f6, #8baefa);
            padding: 14px 20px;
            color: white;
        }
        
        .agenda-scroll {
            overflow-y: auto;
            max-height: 380px;
            padding: 16px;
        }
        
        .agenda-item {
            display: flex;
            gap: 14px;
            padding: 14px;
            background: #f8fafc;
            border-radius: 16px;
            margin-bottom: 12px;
            border-left: 4px solid #5c78f6;
            transition: all 0.2s;
        }
        
        .agenda-item:hover {
            background: #f1f5f9;
            transform: translateX(5px);
        }
        
        .agenda-time {
            flex-shrink: 0;
            min-width: 70px;
        }
        
        .agenda-time .time-badge {
            background: #5c92f6;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .agenda-title {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
            font-size: 0.85rem;
        }
        
        .agenda-description {
            font-size: 0.7rem;
            color: #64748b;
            margin-bottom: 6px;
            line-height: 1.4;
        }
        
        .agenda-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 0.65rem;
            color: #94a3b8;
        }
        
        .agenda-meta i {
            margin-right: 4px;
            color: #5c9ff6;
        }
        
        .date-badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 600;
            margin-bottom: 12px;
        }
        
        .date-today {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .date-tomorrow {
            background: #f3e8ff;
            color: #6b21a5;
        }
        
        /* Ticker */
        .ticker-container {
            background: linear-gradient(135deg, #4875f3, #3b82f6);
            color: white;
            overflow: hidden;
            padding: 10px 0;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }
        
        .ticker {
            white-space: nowrap;
            display: inline-block;
            animation: ticker 40s linear infinite;
            font-size: 0.8rem;
        }
        
        .ticker-container:hover .ticker {
            animation-play-state: paused;
        }
        
        @keyframes ticker {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        
        /* Popup */
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.95);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .popup video {
            max-width: 90%;
            max-height: 90%;
            border-radius: 20px;
        }
        
        .close-btn {
            position: absolute;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 40px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .close-btn:hover {
            transform: rotate(90deg);
        }
        
        /* ========== RESPONSIVE LAYOUT ========== */
        
        /* Grid Layout Utama */
        .main-grid {
            display: grid;
            gap: 24px;
        }
        
        /* Mobile Portrait */
        @media (max-width: 767px) {
            .header {
                padding: 12px 16px;
            }
            
            .logo {
                width: 42px;
                height: 42px;
            }
            
            .logo img {
                width: 34px;
                height: 34px;
            }
            
            .logo-container h1 {
                font-size: 0.9rem !important;
            }
            
            .logo-container p {
                font-size: 0.6rem !important;
            }
            
            .clock-container {
                padding: 4px 10px;
                font-size: 0.7rem;
            }
            
            .logoppid {
                width: 42px;
                height: 42px;
            }
            
            .logoppid img {
                width: 32px;
                height: 32px;
            }
            
            .main-content {
                padding: 16px;
                padding-bottom: 70px;
            }
            
            .main-grid {
                gap: 16px;
            }
            
            /* Visitor dan Agenda berdampingan di portrait */
            .two-columns {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }
            
            .queue-stats {
                gap: 10px;
                padding: 16px;
            }
            
            .stat-card {
                padding: 12px 8px;
            }
            
            .stat-icon {
                width: 38px;
                height: 38px;
                font-size: 16px;
            }
            
            .stat-value {
                font-size: 1.25rem;
            }
            
            .stat-label {
                font-size: 0.6rem;
            }
            
            .visitor-number {
                font-size: 1.75rem;
            }
            
            .visitor-icon {
                width: 50px;
                height: 50px;
            }
            
            .visitor-icon i {
                font-size: 22px;
            }
            
            .visitor-content {
                padding: 16px;
            }
            
            .agenda-scroll {
                max-height: 260px;
                padding: 12px;
            }
            
            .agenda-item {
                padding: 10px;
                gap: 10px;
            }
            
            .agenda-time {
                min-width: 55px;
            }
            
            .slide-caption h3 {
                font-size: 0.85rem;
            }
            
            .slide-caption p {
                font-size: 0.65rem;
            }
        }
        
        /* Tablet Portrait */
        @media (min-width: 768px) and (max-width: 1023px) {
            .main-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .card-swiper {
                grid-column: 1 / -1;
            }
            
            .two-columns {
                grid-column: 1 / -1;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
            }
            
            .agenda-scroll {
                max-height: 320px;
            }
        }
        
        /* Desktop */
        @media (min-width: 1024px) {
            .main-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .card-swiper {
                grid-column: 1 / 3;
            }
            
            .video-card {
                grid-column: 3 / 4;
            }
            
            .queue-card {
                grid-column: 1 / 2;
            }
            
            .two-columns {
                grid-column: 2 / 4;
                display: grid;
                grid-template-columns: 1fr 1.5fr;
                gap: 20px;
            }
            
            .agenda-scroll {
                max-height: 380px;
            }
        }
        
        /* Large Desktop */
        @media (min-width: 1400px) {
            .main-content {
                padding: 32px;
            }
            
            .main-grid {
                gap: 28px;
            }
            
            .agenda-scroll {
                max-height: 420px;
            }
        }
        
        /* Landscape Mode */
        @media (orientation: landscape) and (max-height: 600px) {
            .main-content {
                padding-bottom: 60px;
            }
            
            .agenda-scroll {
                max-height: 180px;
            }
            
            .queue-stats {
                gap: 8px;
                padding: 12px;
            }
            
            .stat-card {
                padding: 8px 5px;
            }
            
            .stat-icon {
                width: 32px;
                height: 32px;
                font-size: 14px;
            }
            
            .stat-value {
                font-size: 1rem;
            }
            
            .visitor-number {
                font-size: 1.25rem;
            }
            
            .visitor-icon {
                width: 40px;
                height: 40px;
            }
            
            .visitor-icon i {
                font-size: 18px;
            }
            
            .ticker {
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header dengan gradient baru -->
        <header class="header">
            <div class="container mx-auto flex justify-between items-center flex-wrap gap-3">
                <div class="logo-container">
                    <div class="logo">
                        <a href="<?php echo $baseUrl; ?>/admin/dashboard.php">
                            <img src="<?php echo $baseUrl; ?>/<?php echo $logo; ?>" alt="BPS Logo"/>
                        </a>
                    </div>
                    <div>
                        <h1 class="text-base md:text-xl font-bold text-white"><?php echo $satker; ?></h1>
                        <p class="text-[10px] md:text-xs text-white/80">Papan Informasi Digital</p>
                    </div>
                </div>

                <div class="clock-container text-white">
                    <div class="text-xs md:text-sm font-bold" id="tanggal-waktu"></div>
                </div>
 
                <div class="right-logos">
                    <div class="logoppid">
                        <img src="<?php echo $baseUrl; ?>/assets/images/LOGO PPID.png" alt="LOGO PPID"/>
                    </div>
                    <div class="logoppid" onclick="openPopup()">
                        <img src="<?php echo $baseUrl; ?>/assets/images/LOGO PST.png" alt="LOGO PST">
                    </div>
                </div>
            </div>
        </header>

        <main class="main-content">
            <div class="main-grid">
                
                <!-- Card 1: Swiper Slider -->
                <div class="card-swiper">
                    <div class="swiper-container swiper mySwiper">
                        <div class="swiper-wrapper">
                            <?php if (!empty($sliderImages)): ?>
                                <?php foreach ($sliderImages as $image): ?>
                                    <div class="swiper-slide">
                                        <img src="<?php echo $baseUrl; ?>/<?php echo $image['image_path']; ?>" 
                                             alt="<?php echo htmlspecialchars($image['title']); ?>"
                                             loading="lazy">
                                        <?php if (!empty($image['title'])): ?>
                                            <div class="slide-caption">
                                                <h3><?php echo htmlspecialchars($image['title']); ?></h3>
                                                <?php if (!empty($image['description'])): ?>
                                                    <p><?php echo htmlspecialchars($image['description']); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="swiper-slide">
                                    <img src="<?php echo $baseUrl; ?>/assets/images/img10.jpeg" alt="Default Image">
                                </div>
                                <div class="swiper-slide">
                                    <img src="<?php echo $baseUrl; ?>/assets/images/img3.png" alt="Default Image">
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>

                <!-- Card 2: Video -->
                <div class="video-card">
                    <div class="video-header">
                        <div class="flex items-center gap-2">
                            <i class="<?php echo $platformIcon['class'] . ' ' . $platformIcon['color']; ?> text-lg"></i>
                            <h3 class="font-semibold text-sm md:text-base"><?php echo htmlspecialchars($activeVideo['title'] ?? 'Video Player'); ?></h3>
                        </div>
                    </div>
                    <div class="embed-wrapper">
                        <?php if ($activeVideo && !empty($activeVideo['embed_code'])): ?>
                            <?php echo $activeVideo['embed_code']; ?>
                        <?php elseif ($videoId): ?>
                            <iframe
                                src="https://www.youtube.com/embed/<?php echo $videoId; ?>?autoplay=1&mute=1&loop=1&playlist=<?php echo $videoId; ?>&controls=1"
                                title="YouTube video player"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        <?php else: ?>
                            <div class="bg-gray-100 rounded-lg p-8 text-center w-full h-full flex items-center justify-center">
                                <div>
                                    <i class="fas fa-video text-gray-400 text-4xl mb-2"></i>
                                    <p class="text-gray-500 text-sm">Belum ada video</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Card 3: Status Antrian -->
                <div class="queue-card">
                    <div class="queue-header">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-users text-lg"></i>
                            <h2 class="font-bold text-base md:text-lg">Status Antrian PST</h2>
                        </div>
                        <p class="text-[10px] opacity-80 mt-0.5">Layanan Terpadu Satu Pintu</p>
                    </div>
                    <div class="queue-stats">
                        <div class="stat-card stat-waiting">
                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <p class="stat-label">Menunggu</p>
                            <p id="waiting-count" class="stat-value">0</p>
                        </div>
                        <div class="stat-card stat-processing">
                            <div class="stat-icon">
                                <i class="fas fa-spinner fa-pulse"></i>
                            </div>
                            <p class="stat-label">Diproses</p>
                            <p id="processing-count" class="stat-value">0</p>
                        </div>
                        <div class="stat-card stat-completed">
                            <div class="stat-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <p class="stat-label">Selesai</p>
                            <p id="completed-count" class="stat-value">0</p>
                        </div>
                    </div>
                </div>

                <!-- Two Columns: Jumlah Tamu & Agenda (berdampingan di portrait) -->
                <div class="two-columns">
                    
                    <!-- Card 4: Jumlah Tamu -->
                    <div class="visitor-card">
                        <div class="visitor-header">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-chart-line text-lg"></i>
                                <h2 class="font-bold text-base md:text-lg">Jumlah Tamu</h2>
                            </div>
                            <p class="text-[10px] opacity-80 mt-0.5">Total Pengunjung Terdaftar</p>
                        </div>
                        <div class="visitor-content">
                            <div class="visitor-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <p class="visitor-number"><?php echo number_format($jumlah_data); ?></p>
                            <p class="visitor-label">Orang Terdaftar</p>
                        </div>
                    </div>

                    <!-- Card 5: Agenda -->
                    <div class="agenda-card">
                        <div class="agenda-header">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-calendar-alt text-lg"></i>
                                    <h2 class="font-bold text-base md:text-lg">Agenda</h2>
                                </div>
                                <span class="text-[9px] bg-white/20 px-2 py-0.5 rounded-full">
                                    <?php echo date('d/m/Y'); ?> - <?php echo date('d/m/Y', strtotime('+1 day')); ?>
                                </span>
                            </div>
                            <p class="text-[10px] opacity-80 mt-0.5">Hari Ini & Besok</p>
                        </div>
                        
                        <div class="agenda-scroll" id="agendaScroll">
                            <?php if (is_array($todayAgenda) && count($todayAgenda) > 0): ?>
                                <?php foreach ($agendaByDate as $date => $items): ?>
                                    <div>
                                        <div class="date-badge <?php echo ($date == date('Y-m-d')) ? 'date-today' : 'date-tomorrow'; ?>">
                                            <i class="far fa-calendar-alt mr-1"></i>
                                            <?php 
                                            if ($date == date('Y-m-d')) {
                                                echo "HARI INI - " . date('d/m/Y', strtotime($date));
                                            } else {
                                                echo "BESOK - " . date('d/m/Y', strtotime($date));
                                            }
                                            ?>
                                        </div>
                                        
                                        <?php foreach ($items as $item): ?>
                                            <div class="agenda-item">
                                                <div class="agenda-time">
                                                    <span class="time-badge">
                                                        <?php echo !empty($item['jam']) ? date('H:i', strtotime($item['jam'])) : '---'; ?>
                                                    </span>
                                                </div>
                                                <div class="flex-1">
                                                    <h4 class="agenda-title">
                                                        <?php echo htmlspecialchars($item['title'] ?? 'No Title'); ?>
                                                    </h4>
                                                    <p class="agenda-description">
                                                        <?php echo htmlspecialchars($item['description'] ?? ''); ?>
                                                    </p>
                                                    <div class="agenda-meta">
                                                        <span>
                                                            <i class="fas fa-map-marker-alt"></i>
                                                            <?php echo htmlspecialchars($item['location'] ?? 'No Location'); ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-8 text-gray-500">
                                    <i class="fas fa-calendar-times text-3xl mb-2 opacity-50"></i>
                                    <p class="text-sm">Tidak ada agenda</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                </div>
            </div>
        </main>
                        
        <div class="ticker-container">
            <div class="ticker">
                <i class="fas fa-bullhorn mr-2"></i>
                •• Layanan Pengaduan • Tatap Muka: di PST BPS Kabupaten Solok Selatan • 
                Kotak Pengaduan: di PST BPS Kabupaten Solok Selatan • Email: bps1310@bps.go.id • 
                Telepon/WhatsApp: 0821-8000-1310 • Link Pengaduan: s.bps.go.id/pengaduan-1310 ••
            </div>
        </div>
    </div>
   
    <div class="popup" id="popupVideo">
        <span class="close-btn" onclick="closePopup()">&times;</span>
        <video id="myVideo" src="<?php echo $baseUrl; ?>/assets/images/ppid.mp4" autoplay muted playsinline></video>
    </div>                  
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script>
        // Update DateTime
        function updateDateTime() {
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            const dateStr = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
            const timeStr = `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}:${now.getSeconds().toString().padStart(2, '0')}`;
            
            document.getElementById('tanggal-waktu').textContent = `${dateStr} - ${timeStr}`;
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);
        
        // Load Queue Data
        function loadQueueData() {
            fetch('<?php echo $baseUrl; ?>/api/get_queue.php')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('waiting-count').textContent = data.waiting?.length || 0;
                    document.getElementById('processing-count').textContent = data.processing?.length || 0;
                    document.getElementById('completed-count').textContent = data.completed?.length || 0;
                })
                .catch(error => console.error('Error:', error));
        }
        
        loadQueueData();
        setInterval(loadQueueData, 5000);
        
        // Initialize Swiper
        const swiper = new Swiper(".mySwiper", {
            loop: true,
            autoplay: { delay: 5000, disableOnInteraction: false },
            pagination: { el: ".swiper-pagination", clickable: true },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
            autoHeight: true,
        });
        
        // Popup Functions
        const popup = document.getElementById("popupVideo");
        const video = document.getElementById("myVideo");
        let closeTimer;
        
        window.openPopup = function() {
            popup.style.display = "flex";
            if (video) {
                video.currentTime = 0;
                video.muted = false;
                video.play().catch(e => console.log('Auto-play prevented:', e));
            }
            closeTimer = setTimeout(closePopup, 25000);
        };
        
        window.closePopup = function() {
            if (video) video.pause();
            popup.style.display = "none";
            if (closeTimer) clearTimeout(closeTimer);
        };
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && popup.style.display === 'flex') {
                closePopup();
            }
        });
        
        // Auto scroll agenda
        document.addEventListener('DOMContentLoaded', function() {
            const agendaScroll = document.getElementById('agendaScroll');
            if (agendaScroll && agendaScroll.children.length > 5) {
                let scrollAmount = 0;
                let isPaused = false;
                const scrollInterval = setInterval(() => {
                    if (!isPaused && agendaScroll) {
                        scrollAmount += 0.5;
                        if (scrollAmount >= agendaScroll.scrollHeight - agendaScroll.clientHeight) {
                            scrollAmount = 0;
                        }
                        agendaScroll.scrollTop = scrollAmount;
                    }
                }, 30);
                
                agendaScroll.addEventListener('mouseenter', () => isPaused = true);
                agendaScroll.addEventListener('mouseleave', () => isPaused = false);
            }
        });
    </script>
</body>
</html>