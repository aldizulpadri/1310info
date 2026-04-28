<?php
session_start();

// Matikan error reporting untuk output
error_reporting(0);
ini_set('display_errors', 0);

require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Video.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Silakan login terlebih dahulu</div>';
    exit();
}

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Koneksi database gagal</div>';
    exit();
}

$video = new Video($db);
$videos = $video->getAll();
$editingVideo = null;

if (isset($_GET['edit'])) {
    $editingVideo = $video->getById(intval($_GET['edit']));
}
?>

<div class="fade-in">
    <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Video (Multi Platform)</h1>
    </div>

    <div id="alert-message"></div>

    <!-- Form Video -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 mb-6 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/40">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-video text-red-500 mr-2"></i>
                <?php echo $editingVideo ? 'Edit Video' : 'Tambah Video Baru'; ?>
            </h5>
        </div>
        <div class="p-6">
            <form id="video-form" method="POST">
                <?php if ($editingVideo): ?>
                    <input type="hidden" name="id" value="<?php echo $editingVideo['id']; ?>">
                <?php endif; ?>
                
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Video *</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                           id="title" name="title" value="<?php echo $editingVideo ? htmlspecialchars($editingVideo['title']) : ''; ?>" required>
                </div>
                
                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                              id="description" name="description" rows="3"><?php echo $editingVideo ? htmlspecialchars($editingVideo['description']) : ''; ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="video_url" class="block text-sm font-medium text-gray-700 mb-2">URL Video *</label>
                    <input type="url" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                           id="video_url" name="video_url" 
                           placeholder="https://www.youtube.com/watch?v=... atau https://www.instagram.com/p/... atau https://www.tiktok.com/..."
                           value="<?php echo $editingVideo ? htmlspecialchars($editingVideo['video_url']) : ''; ?>" required>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <span class="text-xs text-gray-500">Contoh URL yang didukung:</span>
                        <span class="text-xs bg-gray-100 px-2 py-1 rounded">YouTube</span>
                        <span class="text-xs bg-gray-100 px-2 py-1 rounded">Instagram</span>
                        <span class="text-xs bg-gray-100 px-2 py-1 rounded">Facebook</span>
                        <span class="text-xs bg-gray-100 px-2 py-1 rounded">TikTok</span>
                    </div>
                </div>
                
                <?php if ($editingVideo && $editingVideo['video_url']): ?>
                <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-700 mb-2">Preview Video:</p>
                    <div class="aspect-w-16 aspect-h-9">
                        <?php echo $video->getEmbedCode($editingVideo['video_url'], '100%', '300px'); ?>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Platform: <?php echo ucfirst($editingVideo['platform']); ?></p>
                </div>
                <?php endif; ?>
                
                <div class="flex gap-3">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        <?php echo $editingVideo ? 'Update Video' : 'Tambah Video'; ?>
                    </button>
                    
                    <?php if ($editingVideo): ?>
                        <a href="#" onclick="loadContent('video_ajax.php'); return false;" 
                           class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            <i class="fas fa-times mr-2"></i>Batal
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Video -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/40">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-list text-blue-500 mr-2"></i>
                Daftar Video
            </h5>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Platform</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (empty($videos)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada视频</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($videos as $index => $item): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $index + 1; ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($item['title']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $platformIcons = [
                                        'youtube' => '<i class="fab fa-youtube text-red-500"></i> YouTube',
                                        'instagram' => '<i class="fab fa-instagram text-pink-500"></i> Instagram',
                                        'facebook' => '<i class="fab fa-facebook text-blue-600"></i> Facebook',
                                        'tiktok' => '<i class="fab fa-tiktok text-black"></i> TikTok',
                                        'other' => '<i class="fas fa-link text-gray-500"></i> Other'
                                    ];
                                    echo $platformIcons[$item['platform']] ?? $item['platform'];
                                    ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($item['is_active'] == 1): ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">
                                            Tidak Aktif
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="setActiveVideo(<?php echo $item['id']; ?>)" 
                                       class="text-green-600 hover:text-green-900 mr-3" title="Set sebagai video utama">
                                        <i class="fas fa-check-circle"></i> Set Aktif
                                    </button>
                                    <button onclick="loadContent('video_ajax.php?edit=<?php echo $item['id']; ?>')" 
                                       class="text-yellow-600 hover:text-yellow-900 mr-3">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button onclick="deleteVideo(<?php echo $item['id']; ?>)" 
                                       class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#video-form').off('submit').on('submit', function(e) {
        e.preventDefault();
        
        // Tampilkan loading
        if ($('#loading').length) $('#loading').removeClass('hidden');
        
        $.ajax({
            url: 'video_process.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            timeout: 30000,
            success: function(response) {
                if ($('#loading').length) $('#loading').addClass('hidden');
                
                if (response.success) {
                    $('#alert-message').html(`
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                    
                    setTimeout(function() {
                        if (typeof loadContent === 'function') {
                            loadContent('video_ajax.php');
                        } else {
                            location.reload();
                        }
                    }, 1500);
                } else {
                    $('#alert-message').html(`
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-exclamation-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                }
            },
            error: function(xhr, status, error) {
                if ($('#loading').length) $('#loading').addClass('hidden');
                
                let errorMsg = error;
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.message) errorMsg = response.message;
                } catch(e) {}
                
                $('#alert-message').html(`
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i> Error: ${errorMsg}
                    </div>
                `);
            }
        });
    });
});

function setActiveVideo(id) {
    if (confirm('Set video ini sebagai video utama yang tampil di halaman depan?')) {
        if ($('#loading').length) $('#loading').removeClass('hidden');
        
        $.ajax({
            url: 'video_process.php',
            type: 'POST',
            data: {set_active_id: id},
            dataType: 'json',
            timeout: 30000,
            success: function(response) {
                if ($('#loading').length) $('#loading').addClass('hidden');
                
                if (response.success) {
                    $('#alert-message').html(`
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                    
                    setTimeout(function() {
                        if (typeof loadContent === 'function') {
                            loadContent('video_ajax.php');
                        } else {
                            location.reload();
                        }
                    }, 1000);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                if ($('#loading').length) $('#loading').addClass('hidden');
                console.error('AJAX Error:', xhr.responseText);
                alert('Gagal set video: ' + error + '\nResponse: ' + xhr.responseText);
            }
        });
    }
}

function deleteVideo(id) {
    if (confirm('Yakin ingin menghapus video ini?')) {
        if ($('#loading').length) $('#loading').removeClass('hidden');
        
        $.ajax({
            url: 'video_process.php',
            type: 'POST',
            data: {delete_id: id},
            dataType: 'json',
            timeout: 30000,
            success: function(response) {
                if ($('#loading').length) $('#loading').addClass('hidden');
                
                if (response.success) {
                    $('#alert-message').html(`
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                    
                    setTimeout(function() {
                        if (typeof loadContent === 'function') {
                            loadContent('video_ajax.php');
                        } else {
                            location.reload();
                        }
                    }, 1000);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                if ($('#loading').length) $('#loading').addClass('hidden');
                console.error('AJAX Error:', xhr.responseText);
                alert('Gagal menghapus data: ' + error);
            }
        });
    }
}
</script>