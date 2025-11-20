<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Gallery.php';
require_once '../classes/Settings.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$gallery = new Gallery();
$settings = new Settings();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update featured images
    for ($i = 1; $i <= 3; $i++) {
        $settingKey = 'featured_image_' . $i;
        if (isset($_POST[$settingKey]) && !empty($_POST[$settingKey])) {
            $settings->setSetting($settingKey, $_POST[$settingKey]);
        }
    }
    
    $message = '<div class="alert alert-success">Pengaturan berhasil disimpan</div>';
}

// Get current settings and gallery items
$featuredImages = [];
for ($i = 1; $i <= 3; $i++) {
    $featuredImages[$i] = $settings->getSetting('featured_image_' . $i);
}

$galleryItems = $gallery->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .featured-preview {
            max-width: 200px;
            max-height: 150px;
            object-fit: cover;
            border-radius: 5px;
            border: 2px solid #dee2e6;
        }
        .selected-image {
            border: 3px solid #0d6efd !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include 'sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Pengaturan Tampilan</h1>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>

                <?php echo $message; ?>

                <!-- Featured Images Settings -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-star me-2"></i>Pengaturan Gambar Unggulan</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            Pilih 3 gambar dari gallery yang akan ditampilkan di halaman utama company profile.
                        </p>
                        
                        <form method="POST">
                            <?php for ($i = 1; $i <= 3; $i++): ?>
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Gambar Unggulan <?php echo $i; ?></label>
                                    
                                    <?php if (empty($galleryItems)): ?>
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Belum ada gambar di gallery. Silakan tambah gambar terlebih dahulu.
                                        </div>
                                    <?php else: ?>
                                        <select class="form-select" name="featured_image_<?php echo $i; ?>" id="featured_image_<?php echo $i; ?>">
                                            <option value="">-- Pilih Gambar --</option>
                                            <?php foreach ($galleryItems as $item): ?>
                                            <option value="<?php echo $item['id']; ?>" 
                                                <?php echo ($featuredImages[$i] == $item['id']) ? 'selected' : ''; ?>
                                                data-image="<?php echo $item['image_path']; ?>"
                                                data-title="<?php echo htmlspecialchars($item['title']); ?>">
                                                <?php echo htmlspecialchars($item['title']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        
                                        <!-- Preview Area -->
                                        <div class="mt-2 p-3 border rounded" id="preview_<?php echo $i; ?>">
                                            <?php 
                                            $currentImageId = $featuredImages[$i];
                                            $currentImage = null;
                                            foreach ($galleryItems as $item) {
                                                if ($item['id'] == $currentImageId) {
                                                    $currentImage = $item;
                                                    break;
                                                }
                                            }
                                            ?>
                                            <?php if ($currentImage): ?>
                                                <div class="text-center">
                                                    <img src="../assets/images/<?php echo $currentImage['image_path']; ?>"
                                                         alt="<?php echo htmlspecialchars($currentImage['title']); ?>" 
                                                         class="featured-preview selected-image">
                                                    <div class="mt-2">
                                                        <strong><?php echo htmlspecialchars($currentImage['title']); ?></strong>
                                                        <br>
                                                        <small class="text-muted"><?php echo htmlspecialchars($currentImage['description']); ?></small>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-center text-muted">
                                                    <i class="fas fa-image fa-3x mb-2"></i>
                                                    <p>Belum ada gambar yang dipilih</p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endfor; ?>
                            
                            <?php if (!empty($galleryItems)): ?>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Simpan Pengaturan
                                </button>
                                <a href="gallery.php" class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i>Tambah Gambar Baru
                                </a>
                            </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Current Gallery -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-images me-2"></i>Gallery Tersedia</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($galleryItems)): ?>
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle me-2"></i>Belum ada gambar dalam gallery.
                                <a href="gallery.php" class="alert-link">Klik di sini untuk menambah gambar</a>.
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($galleryItems as $item): ?>
                                <div class="col-md-3 mb-3">
                                    <div class="card h-100">
                                        <img src="../assets/images/<?php echo $item['image_path']; ?>"
                                             class="card-img-top" 
                                             alt="<?php echo htmlspecialchars($item['title']); ?>"
                                             style="height: 150px; object-fit: cover;">
                                        <div class="card-body">
                                            <h6 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h6>
                                            <p class="card-text small"><?php echo htmlspecialchars(substr($item['description'], 0, 50)); ?>...</p>
                                        </div>
                                        <div class="card-footer bg-transparent">
                                            <small class="text-muted">
                                                ID: <?php echo $item['id']; ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update preview when selection changes
        document.querySelectorAll('select[name^="featured_image_"]').forEach(select => {
            select.addEventListener('change', function() {
                const previewId = 'preview_' + this.name.split('_')[2];
                const previewDiv = document.getElementById(previewId);
                const selectedOption = this.options[this.selectedIndex];
                
                if (selectedOption.value) {
                    const imagePath = selectedOption.getAttribute('data-image');
                    const title = selectedOption.getAttribute('data-title');
                    
                    previewDiv.innerHTML = `
                        <div class="text-center">
                            <img src="../${imagePath}" alt="${title}" class="featured-preview selected-image">
                            <div class="mt-2">
                                <strong>${title}</strong>
                            </div>
                        </div>
                    `;
                } else {
                    previewDiv.innerHTML = `
                        <div class="text-center text-muted">
                            <i class="fas fa-image fa-3x mb-2"></i>
                            <p>Belum ada gambar yang dipilih</p>
                        </div>
                    `;
                }
            });
        });
    </script>
</body>
</html>