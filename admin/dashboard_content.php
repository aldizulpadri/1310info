<?php
// File: admin/dashboard_content.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Silakan login terlebih dahulu</div>';
    exit();
}
?>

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

<script>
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