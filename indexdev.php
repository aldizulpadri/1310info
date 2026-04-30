<?php
require_once 'config/config.php';
require_once 'classes/Database.php';
require_once 'classes/BaseModel.php';
require_once 'classes/Agenda.php';
require_once 'classes/Gallery.php';
require_once 'classes/Video.php';
require_once 'classes/Settings.php'; // Tambahkan ini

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
$baseUrl = $settings['base_url'] ?? 'http://localhost/1310info';
$siteName = $settings['site_name'] ?? $satker;
$footerText = $settings['footer_text'] ?? '© 2024 BPS Kab Solok Selatan. All rights reserved.';
$logo = !empty($settings['logo']) ? $settings['logo'] : 'assets/images/bps.png';
$favicon = !empty($settings['favicon']) ? $settings['favicon'] : 'assets/images/bps.png';
$csv_url = $settings['csv_url'] ?? '';

// Ambil data dari Google Spreadsheet menggunakan URL dari database
$jumlah_data = 0;
if (!empty($csv_url)) {
    $data = @file_get_contents($csv_url);
    if ($data !== false) {
        $rows = array_map("str_getcsv", explode("\n", $data));
        if (!empty($rows) && empty(end($rows)[0])) {
            array_pop($rows);
        }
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?php echo $baseUrl; ?>/<?php echo $favicon; ?>" type="image/x-icon">
    <title>Home <?php echo $satker; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/fontawesome/css/all.min.css">
    <style>
        /* CSS Reset & Base */


.main-content {
    padding: 16px;
    background: linear-gradient(135deg, #667eea 0%, #bbdffd 100%);
    min-height: 100vh;
}

/* Responsive Grid Layout */
.responsive-layout {
    display: grid;
    gap: 20px;
    max-width: 1400px;
    margin: 0 auto;
}

/* Default: Mobile Portrait (1 column) */
.responsive-layout {
    grid-template-columns: 1fr;
}

/* Tablet Portrait & Landscape (2 columns) */
@media (min-width: 768px) {
    .responsive-layout {
        grid-template-columns: repeat(2, 1fr);
    }
    
    /* Make swiper span full width on tablet */
    .card-swiper {
        grid-column: 1 / -1;
    }
}

/* Desktop (3 columns) */
@media (min-width: 1024px) {
    .responsive-layout {
        grid-template-columns: repeat(3, 1fr);
    }
    
    .card-swiper {
        grid-column: 1 / 3;
    }
    
    .card-video {
        grid-column: 3 / 4;
    }
    
    .card-queue {
        grid-column: 1 / 2;
    }
    
    .card-visitor {
        grid-column: 2 / 3;
    }
    
    .card-agenda {
        grid-column: 1 / -1;
    }
}

/* Large Desktop (4 columns) */
@media (min-width: 1280px) {
    .responsive-layout {
        grid-template-columns: repeat(4, 1fr);
    }
    
    .card-swiper {
        grid-column: 1 / 3;
    }
    
    .card-video {
        grid-column: 3 / 5;
    }
    
    .card-queue {
        grid-column: 1 / 2;
    }
    
    .card-visitor {
        grid-column: 2 / 3;
    }
    
    .card-agenda {
        grid-column: 3 / 5;
    }
}

/* Card Styles */
.card-swiper,
.card-video,
.card-queue,
.card-visitor,
.card-agenda {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card-swiper:hover,
.card-video:hover,
.card-queue:hover,
.card-visitor:hover,
.card-agenda:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

/* Swiper Card */
.card-swiper {
    background: transparent;
    box-shadow: none;
}

.swiper-container {
    width: 100%;
    height: auto;
    border-radius: 16px;
    overflow: hidden;
}

.swiper-slide {
    position: relative;
}

.swiper-slide img {
    width: 100%;
    height: auto;
    object-fit: cover;
    aspect-ratio: 16/9;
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
    font-weight: bold;
    margin-bottom: 4px;
}

.slide-caption p {
    font-size: 0.875rem;
    opacity: 0.9;
}

/* Video Card */
.video-container {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.video-header {
    padding: 16px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.video-title {
    font-size: 1rem;
    font-weight: 600;
    margin: 0;
}

.embed-wrapper {
    position: relative;
    padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
    height: 0;
    overflow: hidden;
    flex: 1;
}

.embed-wrapper iframe,
.embed-wrapper > div {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.video-placeholder {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f4f6;
}

/* Queue Card */
.queue-header,
.visitor-header,
.agenda-header {
    padding: 16px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.card-title {
    font-size: 1.125rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-title i {
    font-size: 1.25rem;
}

.queue-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    padding: 20px;
}

.stat-item {
    text-align: center;
    padding: 16px;
    border-radius: 12px;
    transition: transform 0.2s ease;
}

.stat-item:hover {
    transform: scale(1.05);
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

.stat-label {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 8px;
}

.stat-waiting .stat-label { color: #d97706; }
.stat-processing .stat-label { color: #2563eb; }
.stat-completed .stat-label { color: #059669; }

.stat-value {
    font-size: 2rem;
    font-weight: bold;
}

.stat-waiting .stat-value { color: #d97706; }
.stat-processing .stat-value { color: #2563eb; }
.stat-completed .stat-value { color: #059669; }

/* Visitor Card */
.visitor-count {
    text-align: center;
    padding: 40px 20px;
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
}

.visitor-number {
    font-size: 3rem;
    font-weight: bold;
    color: #dc2626;
    margin-bottom: 8px;
}

.visitor-label {
    font-size: 0.875rem;
    color: #7f1d1d;
    font-weight: 500;
}

/* Agenda Card */
.card-agenda {
    display: flex;
    flex-direction: column;
    max-height: 500px;
}

.agenda-date-range {
    font-size: 0.75rem;
    opacity: 0.9;
    margin-left: auto;
}

.agenda-scroll {
    overflow-y: auto;
    flex: 1;
    padding: 16px;
}

/* Custom Scrollbar */
.agenda-scroll::-webkit-scrollbar {
    width: 6px;
}

.agenda-scroll::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.agenda-scroll::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.agenda-scroll::-webkit-scrollbar-thumb:hover {
    background: #555;
}

.agenda-grid {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.date-header {
    margin-bottom: 8px;
}

.date-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.date-today {
    background: #dbeafe;
    color: #1e40af;
}

.date-tomorrow {
    background: #f3e8ff;
    color: #6b21a5;
}

.agenda-item {
    display: flex;
    gap: 16px;
    padding: 12px;
    background: #f9fafb;
    border-radius: 12px;
    margin-bottom: 12px;
    transition: all 0.2s ease;
    border-left: 3px solid #667eea;
}

.agenda-item:hover {
    background: #f3f4f6;
    transform: translateX(4px);
}

.agenda-time {
    flex-shrink: 0;
    min-width: 60px;
    font-weight: bold;
    color: #667eea;
    font-size: 0.875rem;
}

.agenda-content {
    flex: 1;
}

.agenda-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 4px;
}

.agenda-description {
    font-size: 0.75rem;
    color: #6b7280;
    margin-bottom: 6px;
    line-height: 1.4;
}

.agenda-meta {
    display: flex;
    gap: 16px;
    font-size: 0.7rem;
    color: #9ca3af;
}

.agenda-meta i {
    margin-right: 4px;
}

.agenda-empty {
    text-align: center;
    padding: 40px 20px;
    color: #6b7280;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .main-content {
        padding: 12px;
    }
    
    .responsive-layout {
        gap: 12px;
    }
    
    .stat-value {
        font-size: 1.5rem;
    }
    
    .visitor-number {
        font-size: 2rem;
    }
    
    .agenda-time {
        min-width: 50px;
        font-size: 0.75rem;
    }
    
    .agenda-item {
        flex-direction: column;
        gap: 8px;
    }
    
    .agenda-time {
        text-align: left;
    }
}

@media (min-width: 768px) and (max-width: 1023px) {
    .stat-value {
        font-size: 1.75rem;
    }
}

/* Landscape Mode Optimizations */
@media (orientation: landscape) and (max-height: 600px) {
    .main-content {
        padding: 8px;
    }
    
    .responsive-layout {
        gap: 8px;
    }
    
    .card-agenda {
        max-height: 300px;
    }
    
    .stat-item {
        padding: 8px;
    }
    
    .stat-value {
        font-size: 1.25rem;
    }
    
    .visitor-count {
        padding: 20px;
    }
    
    .visitor-number {
        font-size: 1.5rem;
    }
    
    .agenda-item {
        padding: 8px;
        margin-bottom: 8px;
    }
}

/* Loading & Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card-swiper,
.card-video,
.card-queue,
.card-visitor,
.card-agenda {
    animation: fadeIn 0.5s ease-out forwards;
}

.card-swiper { animation-delay: 0s; }
.card-video { animation-delay: 0.1s; }
.card-queue { animation-delay: 0.2s; }
.card-visitor { animation-delay: 0.3s; }
.card-agenda { animation-delay: 0.4s; }
    </style>

    
</head>
<body>
    <div class="dashboard-container">
        <header class="header">
            <div class="container mx-auto flex justify-between items-center">
                <div class="logo-container">
                    <div class="logo">
                        <a href="<?php echo $baseUrl; ?>/admin/dashboard.php">
                            <img src="<?php echo $baseUrl; ?>/<?php echo $logo; ?>" alt="BPS Logo"/>
                        </a>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold"><?php echo $satker; ?></h1>
                        <p class="text-xs md:text-sm opacity-75">Papan Informasi</p>
                    </div>
                </div>

                <div class="clock-container">
                    <div class="text-xl font-bold" id="tanggal-waktu"></div>
                </div>
 
                <div class="right-logos">
                    <div class="logoppid">
                        <img src="<?php echo $baseUrl; ?>/assets/images/LOGO PPID.png" alt="LOGO PPID Logo"/>
                    </div>
                    <div class="logoppid" onclick="openPopup()">
                        <img src="<?php echo $baseUrl; ?>/assets/images/LOGO PST.png" alt="LOGO PST">
                    </div>
                </div>
            </div>
        </header>
<main class="main-content">
    <div class="responsive-layout">
        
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
                        <div class="swiper-slide">
                            <img src="<?php echo $baseUrl; ?>/assets/images/img6.png" alt="Default Image">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>

        <!-- Card 2: Video Container -->
        <div class="card-video">
            <div class="video-container">
                <?php if ($activeVideo && !empty($activeVideo['title'])): ?>
                    <div class="video-header">
                        <div class="flex items-center gap-2">
                            <?php
                            $platformIcon = [
                                'youtube' => '<i class="fab fa-youtube text-red-500 text-xl"></i>',
                                'instagram' => '<i class="fab fa-instagram text-pink-500 text-xl"></i>',
                                'facebook' => '<i class="fab fa-facebook text-blue-600 text-xl"></i>',
                                'tiktok' => '<i class="fab fa-tiktok text-xl"></i>',
                                'twitter' => '<i class="fab fa-twitter text-blue-400 text-xl"></i>',
                                'vimeo' => '<i class="fab fa-vimeo text-blue-500 text-xl"></i>',
                            ];
                            $platform = isset($activeVideo['platform']) ? $activeVideo['platform'] : 'other';
                            echo isset($platformIcon[$platform]) ? $platformIcon[$platform] : '<i class="fas fa-video text-gray-500 text-xl"></i>';
                            ?>
                            <h3 class="video-title"><?php echo htmlspecialchars($activeVideo['title']); ?></h3>
                        </div>
                    </div>
                <?php endif; ?>
                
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
                        <div class="video-placeholder">
                            <div>
                                <i class="fas fa-video text-gray-400 text-5xl mb-3"></i>
                                <p class="text-gray-500">Belum ada video yang ditampilkan</p>
                                <p class="text-xs text-gray-400 mt-2">Admin dapat menambahkan video melalui panel admin</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Card 3: Status Antrian Pelayanan PST -->
        <div class="card-queue">
            <div class="queue-header">
                <h2 class="card-title">
                    <i class="fas fa-users"></i>
                    Status Antrian Pelayanan PST
                </h2>
            </div>
            
            <div class="queue-stats">
                <div class="stat-item stat-waiting">
                    <p class="stat-label">Menunggu</p>
                    <p id="waiting-count" class="stat-value">0</p>
                </div>
                <div class="stat-item stat-processing">
                    <p class="stat-label">Diproses</p>
                    <p id="processing-count" class="stat-value">0</p>
                </div>
                <div class="stat-item stat-completed">
                    <p class="stat-label">Selesai</p>
                    <p id="completed-count" class="stat-value">0</p>
                </div>
            </div>
        </div>

        <!-- Card 4: Jumlah Tamu -->
        <div class="card-visitor">
            <div class="visitor-header">
                <h2 class="card-title">
                    <i class="fas fa-chart-line"></i>
                    Jumlah Tamu
                </h2>
            </div>
            <div class="visitor-count">
                <p class="visitor-number"><?php echo number_format($jumlah_data); ?></p>
                <p class="visitor-label">Orang Terdaftar</p>
            </div>
        </div>

        <!-- Card 5: Agenda Hari Ini & Besok -->
        <div class="card-agenda">
            <div class="agenda-header">
                <h2 class="card-title">
                    <i class="fas fa-calendar-alt"></i>
                    Agenda Hari Ini & Besok
                </h2>
                <span class="agenda-date-range">
                    <?php echo date('d/m/Y'); ?> - <?php echo date('d/m/Y', strtotime('+1 day')); ?>
                </span>
            </div>
            
            <div class="agenda-scroll" data-count="<?php echo count($todayAgenda); ?>">
                <div class="agenda-grid">
                    <?php if (is_array($todayAgenda) && count($todayAgenda) > 0): ?>
                        <?php foreach ($agendaByDate as $date => $items): ?>
                            <div class="date-header">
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
                            </div>
                            
                            <?php foreach ($items as $item): ?>
                                <div class="agenda-item">
                                    <div class="agenda-time">
                                        <?php echo !empty($item['jam']) ? date('H:i', strtotime($item['jam'])) : '---'; ?>
                                    </div>
                                    <div class="agenda-content">
                                        <h4 class="agenda-title">
                                            <?php echo htmlspecialchars($item['title'] ?? 'No Title'); ?>
                                        </h4>
                                        <p class="agenda-description">
                                            <?php echo htmlspecialchars($item['description'] ?? ''); ?>
                                        </p>
                                        <div class="agenda-meta">
                                            <span class="agenda-location">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <?php echo htmlspecialchars($item['location'] ?? 'No Location'); ?>
                                            </span>
                                            <span class="agenda-date">
                                                <i class="far fa-calendar-alt"></i>
                                                <?php echo date('d/m/Y', strtotime($item['event_date'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="agenda-empty">
                            <div class="text-4xl mb-2">📅</div>
                            <p class="text-lg">Tidak ada agenda untuk hari ini dan besok</p>
                            <p class="text-sm mt-2">Hari ini: <?php echo date('d/m/Y'); ?></p>
                            <p class="text-sm">Besok: <?php echo date('d/m/Y', strtotime('+1 day')); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</main>

                        
        <div class="ticker-container">
            <div class="ticker">
                •• Layanan Pengaduan •
                • Tatap Muka: di PST BPS Kabupaten Solok Selatan •
                • Kotak Pengaduan: di PST BPS Kabupaten Solok Selatan •
                • Email: bps1310@bps.go.id •
                • Telepon/WhatsApp: 0821-8000-1310 •
                • Link Pengaduan: s.bps.go.id/pengaduan-1310 •
            </div>
        </div>
    </div>
   
    <div class="popup" id="popupVideo">
        <span class="close-btn" onclick="closePopup()">&times;</span>
        <video id="myVideo" src="<?php echo $baseUrl; ?>/assets/images/ppid.mp4" autoplay muted></video>
    </div>                  
    
    <script>
        function updateDateTime() {
            const now = new Date();
            const hariNama = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const hari = hariNama[now.getDay()];
            const tanggal = now.getDate();
            const bulanNama = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const bulan = bulanNama[now.getMonth()];
            const tahun = now.getFullYear();
            const jam = now.getHours().toString().padStart(2, '0');
            const menit = now.getMinutes().toString().padStart(2, '0');
            const detik = now.getSeconds().toString().padStart(2, '0');
            const teks = `${hari}, ${tanggal} ${bulan} ${tahun} - ${jam}:${menit}:${detik}`;
            document.getElementById('tanggal-waktu').textContent = teks;
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);
        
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
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper(".mySwiper", {
            loop: true,
            autoplay: { delay: 5000, disableOnInteraction: false },
            pagination: { el: ".swiper-pagination", clickable: true },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
            autoHeight: true,
        });
    </script>
    
    <script>
        const popup = document.getElementById("popupVideo");
        const video = document.getElementById("myVideo");
        let closeTimer;

        function openPopup() {
            popup.style.display = "flex";
            if (video) {
                video.currentTime = 0;
                video.muted = false;
                video.play().catch(e => console.log('Auto-play prevented:', e));
            }
            closeTimer = setTimeout(closePopup, 25000);
        }

        function closePopup() {
            if (video) video.pause();
            popup.style.display = "none";
            if (closeTimer) clearTimeout(closeTimer);
        }
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && popup.style.display === 'flex') {
                closePopup();
            }
        });
    </script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const agendaScroll = document.querySelector('.agenda-scroll');
            const agendaGrid = document.querySelector('.agenda-scroll .agenda-grid');
            
            if (agendaScroll && agendaGrid) {
                const itemCount = agendaGrid.children.length;
                
                if (itemCount > 5) {
                    agendaScroll.classList.add('auto-scroll');
                    
                    let scrollAmount = 0;
                    let scrollInterval;
                    let isPaused = false;
                    
                    function startScroll() {
                        if (scrollInterval) clearInterval(scrollInterval);
                        
                        scrollInterval = setInterval(() => {
                            if (!isPaused && agendaScroll) {
                                scrollAmount += 0.8;
                                
                                if (scrollAmount >= agendaScroll.scrollHeight - agendaScroll.clientHeight) {
                                    scrollAmount = 0;
                                }
                                
                                agendaScroll.scrollTop = scrollAmount;
                            }
                        }, 30);
                    }
                    
                    agendaScroll.addEventListener('mouseenter', () => {
                        isPaused = true;
                    });
                    
                    agendaScroll.addEventListener('mouseleave', () => {
                        isPaused = false;
                    });
                    
                    startScroll();
                }
            }
        });
    </script>
</body>
</html>