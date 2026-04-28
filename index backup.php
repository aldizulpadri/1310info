<?php
require_once 'config/config.php';
require_once 'classes/BaseModel.php';
require_once 'classes/Agenda.php';
require_once 'classes/Database.php';
require_once 'config/Database.php';

$agenda = new Agenda();
$todayAgenda = $agenda->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/images/bps.png" type="image/x-icon">
    <title>Home <?php echo Atur::SATKER;?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/css/master.css">
    <style>
   
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <header class="header">
            <div class="container mx-auto flex justify-between items-center">
                <div class="logo-container">
                    <div class="logo"><a href="http://localhost/1310info/admin/dashboard.php">
                        <img src="assets/images/bps.png" alt="BPS Logo"/>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold"><?php echo Atur::SATKER;?></h1>
                        <p class="text-xs md:text-sm opacity-75">Papan Informasi </p>
                    </div>
                </div>
                </a>

                <div class="clock-container">
                    <div class="text-xl font-bold" id="tanggal-waktu"></div>
                </div>
 
            <!-- Kumpulan logo kanan -->
            <div class="right-logos">
                <div class="logoppid">
                    <img src="assets/images/LOGO PPID.png" alt="LOGO PPID Logo"/>
                </div>
                <div class="logoppid" onclick="openPopup()">
                    <img src="assets/images/LOGO PST.png" alt="LOGO PST">
                </div>
            </div>

            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Image Slider -->
            <div class="swiper-container swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="assets/images/img10.jpeg" alt="Kegiatan BPS 1">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/img3.png" alt="Kegiatan BPS 2">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/img6.png" alt="Kegiatan BPS 3">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/img10.jpeg" alt="Kegiatan BPS 1">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/img7.png" alt="Kegiatan BPS 4">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/img8.png" alt="Kegiatan BPS 2">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/img9.png" alt="Kegiatan BPS 3">
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/images/maklumat.png" alt="Kegiatan BPS 4">
                    </div>
                </div>
            </div>


             <div class="stats-grid">
               
            <!-- Chart Card -->
            <div class="video-container">

                     <iframe
                    src="https://www.youtube.com/embed/8MVPco3T4YM?autoplay=1&mute=1&loop=1&playlist=8MVPco3T4YM&controls=0&modestbranding=1&rel=0"
                    title="YouTube video player"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
                </iframe>
                <!-- </div> -->
            </div>

            <!-- Antrian Card -->

            <div class="card bg-white p-6 rounded-lg shadow-md border border-blue-200">
                <h2 class="text-xl font-semibold text-blue-700 mb-4 font-bold">Status  Antrian Pelayanan PST</h2>
                <div class="grid grid-cols-3 gap-4">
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
                 
                     <div class="chart-container">
                         <h2 class="text-xl font-semibold text-blue-700 mb-4 font-bold">Jumlah Tamu</h2>
                       <div class="bg-red-50 p-4 rounded-lg border border-red-200 text-center">
                            <p class="text-3xl font-bold text-red-600" id="completed-count"><?php echo "$jumlah_data Orang"; ?></p>

                       </div>                        
                    </div>  
                     <div class="">
                         <h2 class="lay text-xl font-semibold text-blue-700 mb-4 font-bold">Agenda</h2>
                         <div class="agenda-scroll">
                         <div class="agenda-grid">
                    <?php if (count($todayAgenda) > 0): ?>
                    <?php foreach ($todayAgenda as $item): ?>
                    <div class="agenda-horizontal p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="text-center mb-3">
                            <span class="bg-blue-600 text-white text-sm font-bold px-3 py-2 rounded">
                                <?php 
                                echo !empty($item['jam'])
                                    ? date('H:i', strtotime($item['jam']))
                                    : '-';
                                ?>
                            </span>
                        </div>
                        <div class="text-center">
                            <h4 class="font-semibold text-gray-800 text-lg mb-2">
                                <?php echo $item['title']; ?>
                            </h4>
                            <p class="text-gray-600 text-sm">
                                📍 <?php echo $item['location']; ?>
                            </p>
                            <p class="text-gray-500 text-sm">
                                📅 
                                <?php 
                                echo !empty($item['event_date'])
                                    ? date('d/m/Y', strtotime($item['event_date']))
                                    : 'Belum ditentukan'; 
                                ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-3 text-center py-8 text-gray-500 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="text-4xl mb-2">📅</div>
                        <p class="text-lg">Tidak ada agenda untuk hari ini</p>
                    </div>
                <?php endif; ?>


                </div><!-- end agenda-grid -->
                </div>

                    </div>   
            </div>

        </div>
            <!-- Video -->
<!-- 
            <div class="video-container ">
                <iframe
                    src="https://www.youtube.com/embed/L86LTnOeXQE?autoplay=1&mute=1&loop=1&playlist=L86LTnOeXQE&controls=0&modestbranding=1&rel=0"
                    title="YouTube video player"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
                </iframe>
            </div> -->
        </main>
                        
        <!-- Ticker -->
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
   
    <!-- Popup fullscreen -->
<div class="popup" id="popupVideo">
    <span class="close-btn" onclick="closePopup()">&times;</span>
    <video id="myVideo" src="img/ppid.mp4" autoplay muted></video>
</div>                  
    <script>
        // Clock and Date Function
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


    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script>
        // Initialize Swiper
        const swiper = new Swiper(".mySwiper", {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            }
        });
    </script>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Queue data
            let queueData = {
                waiting: [],
                processing: [],
                completed: []
            };

            // DOM elements
            const nameInput = document.getElementById('name');
            const waitingCount = document.getElementById('waiting-count');
            const processingCount = document.getElementById('processing-count');
            const completedCount = document.getElementById('completed-count');

            // Load initial data from MySQL
            loadQueueData();

            // Load queue data from MySQL
            function loadQueueData() {
                fetch('api/get_queue.php')
                    .then(response => response.json())
                    .then(data => {
                        queueData.waiting = data.waiting;
                        queueData.processing = data.processing;
                        queueData.completed = data.completed;
                        updateQueueDisplay();
                    })
                    .catch(error => console.error('Error loading queue data:', error));
            }

            // Update queue display
            function updateQueueDisplay() {
                // Update counts
                waitingCount.textContent = queueData.waiting.length;
                processingCount.textContent = queueData.processing.length;
                completedCount.textContent = queueData.completed.length;

            }

            // data dari spreadsheets
         setInterval(() => {
        fetch('data-tamu.php')
            .then(res => res.text())
            .then(data => {
                document.getElementById('hasil').innerHTML = data;
            });
         }, 5000); // refresh tiap 5 detik

            
            // Initial display update
            updateQueueDisplay();
        });
    </script>
<script>
    const popup = document.getElementById("popupVideo");
    const video = document.getElementById("myVideo");
    let closeTimer;

    function openPopup() {
        popup.style.display = "flex";
        video.currentTime = 0;
        video.muted = false; // pastikan suara aktif
        video.play();

        // Auto close setelah 25 detik
        closeTimer = setTimeout(closePopup, 25000);
    }

    function closePopup() {
        video.pause();
        popup.style.display = "none";
        clearTimeout(closeTimer);
    }
</script>
</body>
</html>