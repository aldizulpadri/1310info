<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Gallery.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$gallery = new Gallery();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        // Delete gallery item
        $item = $gallery->getById($_POST['delete_id']);
        if ($item && file_exists('../' . $item['image_path'])) {
            unlink('../' . $item['image_path']);
        }
        
        if ($gallery->delete($_POST['delete_id'])) {
            $message = '<div class="alert alert-success">Gambar berhasil dihapus</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal menghapus gambar</div>';
        }
    } else {
        $data = [
            'title' => $_POST['title'],
            'description' => $_POST['description']
        ];
        
        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $uploadDir = '../assets/images/gallery/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;
            
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $fileExtension = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));
            
            if (in_array($fileExtension, $allowedTypes)) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $data['image_path'] = 'assets/images/gallery/' . $fileName;
                } else {
                    $message = '<div class="alert alert-danger">Gagal mengupload gambar</div>';
                }
            } else {
                $message = '<div class="alert alert-danger">Format file tidak didukung</div>';
            }
        }
        
        if (empty($message)) {
            if (isset($_POST['id']) && !empty($_POST['id'])) {
                // Update gallery item
                if ($gallery->update($_POST['id'], $data)) {
                    $message = '<div class="alert alert-success">Gambar berhasil diupdate</div>';
                } else {
                    $message = '<div class="alert alert-danger">Gagal mengupdate gambar</div>';
                }
            } else {
                // Create new gallery item
                if ($gallery->create($data)) {
                    $message = '<div class="alert alert-success">Gambar berhasil ditambahkan</div>';
                } else {
                    $message = '<div class="alert alert-danger">Gagal menambahkan gambar</div>';
                }
            }
        }
    }
}

$galleryItems = $gallery->getAll();
$editingItem = null;

if (isset($_GET['edit'])) {
    $editingItem = $gallery->getById($_GET['edit']);
}

if (isset($_GET['delete'])) {
    $item = $gallery->getById($_GET['delete']);
    if ($item && file_exists('../' . $item['image_path'])) {
        unlink('../' . $item['image_path']);
    }
    
    if ($gallery->delete($_GET['delete'])) {
        $message = '<div class="alert alert-success">Gambar berhasil dihapus</div>';
    } else {
        $message = '<div class="alert alert-danger">Gagal menghapus gambar</div>';
    }
    header('Location: gallery.php?message=' . urlencode($message));
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Gallery - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gallery-image {
            max-width: 150px;
            max-height: 100px;
            object-fit: cover;
            border-radius: 5px;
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
                    <h1 class="h2">Kelola Gallery</h1>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>

                <?php echo $message; ?>

                <!-- Form Gallery -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><?php echo $editingItem ? 'Edit Gambar' : 'Tambah Gambar Baru'; ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <?php if ($editingItem): ?>
                                <input type="hidden" name="id" value="<?php echo $editingItem['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Gambar</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo $editingItem ? $editingItem['title'] : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi Gambar</label>
                                <textarea class="form-control" id="description" name="description" rows="3" required><?php echo $editingItem ? $editingItem['description'] : ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="image" class="form-label">
                                    <?php echo $editingItem ? 'Gambar Baru (kosongkan jika tidak ingin mengubah)' : 'Pilih Gambar'; ?>
                                </label>
                                <input type="file" class="form-control" id="image" name="image" 
                                       accept="image/*" <?php echo $editingItem ? '' : 'required'; ?>>
                                <?php if ($editingItem): ?>
                                    <div class="mt-2">
                                        <img src="../<?php echo $editingItem['image_path']; ?>" alt="Current image" class="gallery-image">
                                        <div class="form-text">Gambar saat ini</div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                <?php echo $editingItem ? 'Update Gambar' : 'Tambah Gambar'; ?>
                            </button>
                            
                            <?php if ($editingItem): ?>
                                <a href="gallery.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Daftar Gallery -->
                <div class="card">
                    <div class="card-header">
                        <h5>Daftar Gallery</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($galleryItems)): ?>
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle me-2"></i>Belum ada gambar dalam gallery.
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($galleryItems as $item): ?>
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100">
                                        <img src="../<?php echo $item['image_path']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>" style="height: 200px; object-fit: cover;">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                                            <p class="card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                                            <p class="card-text">
                                                <small class="text-muted">
                                                    Ditambahkan: <?php echo date('d/m/Y H:i', strtotime($item['created_at'])); ?>
                                                </small>
                                            </p>
                                        </div>
                                        <div class="card-footer">
                                            <div class="btn-group w-100">
                                                <a href="gallery.php?edit=<?php echo $item['id']; ?>" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <a href="gallery.php?delete=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Yakin hapus gambar ini?')">
                                                    <i class="fas fa-trash me-1"></i>Hapus
                                                </a>
                                            </div>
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
</body>
</html>