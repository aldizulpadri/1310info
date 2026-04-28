<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Silakan login terlebih dahulu</div>';
    exit();
}

require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Gallery.php';

if (!class_exists('Gallery')) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Error: Class Gallery tidak ditemukan</div>';
    exit();
}

// Buat koneksi database
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Koneksi database gagal</div>';
    exit();
}

// Instansiasi Gallery dengan parameter $db
$gallery = new Gallery($db);
$galleries = $gallery->getAll();
$editingGallery = null;

if (isset($_GET['edit'])) {
    $editingGallery = $gallery->getById(intval($_GET['edit']));
}
?>

<div class="fade-in">
    <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Gallery</h1>
    </div>

    <div id="alert-message"></div>

    <!-- Form Gallery -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 mb-6 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/40">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-images text-amber-500 mr-2"></i>
                <?php echo $editingGallery ? 'Edit Gallery' : 'Tambah Gallery Baru'; ?>
            </h5>
        </div>
        <div class="p-6">
            <form id="gallery-form" method="POST" enctype="multipart/form-data">
                <?php if ($editingGallery): ?>
                    <input type="hidden" name="id" value="<?php echo $editingGallery['id']; ?>">
                    <input type="hidden" name="old_image" value="<?php echo $editingGallery['image_path']; ?>">
                <?php endif; ?>
                
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Gallery *</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                           id="title" name="title" value="<?php echo $editingGallery ? htmlspecialchars($editingGallery['title']) : ''; ?>" required>
                </div>
                
                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                              id="description" name="description" rows="3"><?php echo $editingGallery ? htmlspecialchars($editingGallery['description']) : ''; ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        Foto Gallery <?php echo $editingGallery ? '(Kosongkan jika tidak ingin mengubah)' : '*'; ?>
                    </label>
                    
                    <?php if ($editingGallery && $editingGallery['image_path']): ?>
                        <div class="mb-3 p-3 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-600 mb-2">Foto saat ini:</p>
                            <img src="../<?php echo $editingGallery['image_path']; ?>" 
                                 alt="Current image" 
                                 class="h-32 w-auto object-cover rounded-lg border border-gray-200">
                            <p class="text-xs text-gray-500 mt-1">Path: <?php echo $editingGallery['image_path']; ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <input type="file" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                           id="image" name="image" accept="image/*" <?php echo $editingGallery ? '' : 'required'; ?>>
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG, GIF. Maksimal 5MB</p>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        <?php echo $editingGallery ? 'Update Gallery' : 'Tambah Gallery'; ?>
                    </button>
                    
                    <?php if ($editingGallery): ?>
                        <a href="#" onclick="loadContent('gallery_ajax.php'); return false;" 
                           class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            <i class="fas fa-times mr-2"></i>Batal
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Gallery -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/40">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-list text-amber-500 mr-2"></i>
                Daftar Gallery
            </h5>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if (empty($galleries)): ?>
                    <div class="col-span-full text-center py-8 text-gray-500">
                        <i class="fas fa-images text-4xl mb-2 block"></i>
                        Belum ada foto gallery
                    </div>
                <?php else: ?>
                    <?php foreach ($galleries as $item): ?>
                    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow">
                        <div class="relative h-48 overflow-hidden bg-gray-100">
                            <img src="../<?php echo $item['image_path']; ?>" 
                                 alt="<?php echo htmlspecialchars($item['title']); ?>"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2"><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-400">
                                    <i class="far fa-calendar-alt mr-1"></i>
                                    <?php echo date('d/m/Y', strtotime($item['created_at'])); ?>
                                </span>
                                <div class="flex gap-2">
                                    <a href="#" onclick="loadContent('gallery_ajax.php?edit=<?php echo $item['id']; ?>'); return false;" 
                                       class="text-yellow-600 hover:text-yellow-800 transition-colors">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="#" onclick="deleteGallery(<?php echo $item['id']; ?>); return false;" 
                                       class="text-red-600 hover:text-red-800 transition-colors">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#gallery-form').off('submit').on('submit', function(e) {
        e.preventDefault();
        
        var fileInput = $('#image')[0];
        if (fileInput.files.length > 0) {
            var file = fileInput.files[0];
            var allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            var maxSize = 5 * 1024 * 1024;
            
            if (!allowedTypes.includes(file.type)) {
                $('#alert-message').html(`
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i> Format file tidak didukung.
                    </div>
                `);
                return;
            }
            
            if (file.size > maxSize) {
                $('#alert-message').html(`
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i> Ukuran file terlalu besar. Maksimal 5MB.
                    </div>
                `);
                return;
            }
        } else if (!<?php echo $editingGallery ? 'true' : 'false'; ?>) {
            $('#alert-message').html(`
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i> Silakan pilih file gambar.
                </div>
            `);
            return;
        }
        
        $('#loading').removeClass('hidden');
        
        var formData = new FormData(this);
        
        $.ajax({
            url: 'gallery_process.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#loading').addClass('hidden');
                
                if (response.success) {
                    $('#alert-message').html(`
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                    
                    setTimeout(function() {
                        if (typeof loadContent === 'function') {
                            loadContent('gallery_ajax.php');
                        } else {
                            location.reload();
                        }
                    }, 1000);
                } else {
                    $('#alert-message').html(`
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-exclamation-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                }
            },
            error: function(xhr, status, error) {
                $('#loading').addClass('hidden');
                $('#alert-message').html(`
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i> Terjadi kesalahan: ${error}
                    </div>
                `);
            }
        });
    });
});

function deleteGallery(id) {
    if (confirm('Yakin ingin menghapus gallery ini?')) {
        $('#loading').removeClass('hidden');
        
        $.ajax({
            url: 'gallery_process.php',
            type: 'POST',
            data: {delete_id: id},
            dataType: 'json',
            success: function(response) {
                $('#loading').addClass('hidden');
                
                if (response.success) {
                    $('#alert-message').html(`
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                    
                    setTimeout(function() {
                        if (typeof loadContent === 'function') {
                            loadContent('gallery_ajax.php');
                        } else {
                            location.reload();
                        }
                    }, 1000);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                $('#loading').addClass('hidden');
                alert('Gagal menghapus data: ' + error);
            }
        });
    }
}
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>