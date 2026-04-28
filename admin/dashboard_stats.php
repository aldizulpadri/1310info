<?php
session_start();
require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Agenda.php';
require_once '../classes/Video.php';
require_once '../classes/Gallery.php';

if (!isset($_SESSION['admin_logged_in'])) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Silakan login</div>';
    exit();
}

$database = new Database();
$db = $database->getConnection();

$agenda = new Agenda($db);
$video = new Video($db);
$gallery = new Gallery($db);

$totalAgenda = count($agenda->getAll());
$totalVideos = count($video->getAll());
$totalGallery = count($gallery->getAll());
global $jumlah_data;
if (!isset($jumlah_data)) {
    $jumlah_data = 0;
}
?>



<!-- Di bagian Stats Cards, tambahkan card Total Video -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Card Total Agenda -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl shadow-lg text-white p-5 card-hover">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-blue-100 text-sm font-medium uppercase tracking-wide">Total Agenda</p>
                <h4 class="text-4xl font-extrabold mt-2"><?php echo $totalAgenda; ?></h4>
            </div>
            <div class="bg-white/20 p-3 rounded-full backdrop-blur-sm">
                <i class="fas fa-calendar-alt text-2xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Card Total Video (BARU) -->
    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-2xl shadow-lg text-white p-5 card-hover">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-red-100 text-sm font-medium uppercase tracking-wide">Total Video</p>
                <h4 class="text-4xl font-extrabold mt-2"><?php echo $totalVideos; ?></h4>
            </div>
            <div class="bg-white/20 p-3 rounded-full backdrop-blur-sm">
                <i class="fab fa-youtube text-2xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Card Total Gallery -->
    <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl shadow-lg text-white p-5 card-hover">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-amber-100 text-sm font-medium uppercase tracking-wide">Total Gallery</p>
                <h4 class="text-4xl font-extrabold mt-2"><?php echo $totalGallery; ?></h4>
            </div>
            <div class="bg-white/20 p-3 rounded-full backdrop-blur-sm">
                <i class="fas fa-images text-2xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Card Total Tamu -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl shadow-lg text-white p-5 card-hover">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-green-100 text-sm font-medium uppercase tracking-wide">Total Tamu</p>
                <h4 class="text-4xl font-extrabold mt-2"><?php echo $jumlah_data; ?> Org</h4>
            </div>
            <div class="bg-white/20 p-3 rounded-full backdrop-blur-sm">
                <i class="fas fa-users text-2xl"></i>
            </div>
        </div>
    </div>
</div>