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
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/master.css">
    <style>
        /* CSS tambahan untuk mengatasi konflik */
        .agenda-scroll {
            overflow-y: auto !important;
            overflow-x: hidden !important;
        }
        
        .agenda-scroll .agenda-grid {
            animation: none !important;
            transform: none !important;
        }
        
        @keyframes scrollUpCustom {
            0% { transform: translateY(0); }
            100% { transform: translateY(-50%); }
        }
        
        .agenda-scroll.auto-scroll .agenda-grid {
            animation: scrollUpCustom 30s linear infinite !important;
        }
        
        .agenda-scroll.auto-scroll:hover .agenda-grid {
            animation-play-state: paused !important;
        }
        
        .embed-wrapper {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }
        
        .embed-wrapper iframe,
        .embed-wrapper video,
        .embed-wrapper > div {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        
        .embed-wrapper .bg-gray-100 {
            position: relative;
            padding-bottom: 0;
            height: auto;
        }
        
        .ticker {
            white-space: nowrap;
            display: inline-block;
            padding-right: 100%;
            font-size: 1rem;
        }
        
        @keyframes tickerAnimation {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        
        .ticker-container .ticker {
            animation: tickerAnimation 35s linear infinite;
        }
        
        .ticker-container:hover .ticker {
            animation-play-state: paused;
        }
        
        @media (max-width: 768px) {
            .embed-wrapper {
                padding-bottom: 75%;
            }
        }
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

            <div class="stats-grid">
                <div class="video-container">
                    <?php if ($activeVideo && !empty($activeVideo['title'])): ?>
                        <div class="mb-3 p-4 bg-white rounded-lg">
                            <div class="flex items-center gap-2 mb-2">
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
                                <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($activeVideo['title']); ?></h3>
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
                            <div class="bg-gray-100 rounded-lg p-8 text-center w-full h-full flex items-center justify-center">
                                <div>
                                    <i class="fas fa-video text-gray-400 text-5xl mb-3"></i>
                                    <p class="text-gray-500">Belum ada video yang ditampilkan</p>
                                    <p class="text-xs text-gray-400 mt-2">Admin dapat menambahkan video melalui panel admin</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card bg-white rounded-lg shadow-md border border-blue-200 flex flex-col">
                    <div class="p-6 flex-1 flex flex-col">
                        <h2 class="text-xl font-semibold text-blue-700 mb-4 font-bold">Status Antrian Pelayanan PST</h2>
                        
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div class="bg-amber-50 p-4 rounded-lg border border-amber-200 text-center">
                                <p class="text-amber-800 text-sm font-medium">Menunggu</p>
                                <p id="waiting-count" class="text-2xl font-bold text-amber-600">0</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 text-center">
                                <p class="text-blue-800 text-sm font-medium">Diproses</p>
                                <p id="processing-count" class="text-2xl font-bold text-blue-600">0</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
                                <p class="text-green-800 text-sm font-medium">Selesai</p>
                                <p id="completed-count" class="text-2xl font-bold text-green-600">0</p>
                            </div>
                        </div>
                         
                        <div class="chart-container mb-6">
                            <h2 class="text-xl font-semibold text-blue-700 mb-4 font-bold">Jumlah Tamu</h2>
                            <div class="bg-red-50 p-4 rounded-lg border border-red-200 text-center">
                                <p class="text-3xl font-bold text-red-600"><?php echo number_format($jumlah_data); ?> Orang</p>
                            </div>                        
                        </div>
                        
                        <div class="mt-4 flex-1 flex flex-col">
                            <h2 class="text-xl font-semibold text-blue-700 mb-4 font-bold flex items-center gap-2">
                                <i class="fas fa-calendar-alt"></i>
                                Agenda Hari Ini & Besok
                                <span class="text-sm font-normal text-gray-500 ml-2">
                                    (<?php echo date('d/m/Y'); ?> - <?php echo date('d/m/Y', strtotime('+1 day')); ?>)
                                </span>
                            </h2>
                            
                            <div class="agenda-scroll" data-count="<?php echo count($todayAgenda); ?>">
                                <div class="agenda-grid">
                                    <?php if (is_array($todayAgenda) && count($todayAgenda) > 0): ?>
                                        <?php foreach ($agendaByDate as $date => $items): ?>
                                            <div class="date-header mb-2 mt-3 first:mt-0">
                                                <div class="bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded-full inline-block">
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
                                                <div class="agenda-horizontal p-4 bg-gradient-to-r from-blue-50 to-white rounded-lg border-l-4 border-blue-500 shadow-sm">
                                                    <div class="flex items-start gap-3">
                                                        <div class="flex-shrink-0 text-center min-w-[70px]">
                                                            <div class="bg-blue-600 text-white text-sm font-bold px-3 py-1 rounded-full inline-block">
                                                                <?php echo !empty($item['jam']) ? date('H:i', strtotime($item['jam'])) : '---'; ?>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="flex-1">
                                                            <h4 class="font-semibold text-gray-800 text-md mb-1">
                                                                <?php echo htmlspecialchars($item['title'] ?? 'No Title'); ?>
                                                            </h4>
                                                            <p class="text-gray-600 text-sm mb-1">
                                                                <?php echo htmlspecialchars($item['description'] ?? ''); ?>
                                                            </p>
                                                            <div class="flex items-center gap-3 text-xs text-gray-500">
                                                                <span class="flex items-center gap-1">
                                                                    <i class="fas fa-map-marker-alt"></i>
                                                                    <?php echo htmlspecialchars($item['location'] ?? 'No Location'); ?>
                                                                </span>
                                                                <span class="flex items-center gap-1">
                                                                    <i class="far fa-calendar-alt"></i>
                                                                    <?php echo date('d/m/Y', strtotime($item['event_date'])); ?>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="text-center py-8 text-gray-500 bg-gray-50 rounded-lg border border-gray-200">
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