<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Video.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$video = new Video();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        // Delete video
        if ($video->delete($_POST['delete_id'])) {
            $message = '<div class="alert alert-success">Video berhasil dihapus</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal menghapus video</div>';
        }
    } else {
        $data = [
            'title' => $_POST['title'],
            'url' => $_POST['url'],
            'description' => $_POST['description']
        ];
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            // Update video
            if ($video->update($_POST['id'], $data)) {
                $message = '<div class="alert alert-success">Video berhasil diupdate</div>';
            } else {
                $message = '<div class="alert alert-danger">Gagal mengupdate video</div>';
            }
        } else {
            // Create new video
            if ($video->create($data)) {
                $message = '<div class="alert alert-success">Video berhasil ditambahkan</div>';
            } else {
                $message = '<div class="alert alert-danger">Gagal menambahkan video</div>';
            }
        }
    }
}

$videos = $video->getAll();
$editingVideo = null;

if (isset($_GET['edit'])) {
    $editingVideo = $video->getById($_GET['edit']);
}

if (isset($_GET['delete'])) {
    if ($video->delete($_GET['delete'])) {
        $message = '<div class="alert alert-success">Video berhasil dihapus</div>';
    } else {
        $message = '<div class="alert alert-danger">Gagal menghapus video</div>';
    }
    header('Location: video.php?message=' . urlencode($message));
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Video - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include 'sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Kelola Video</h1>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>

                <?php echo $message; ?>

                <!-- Form Video -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><?php echo $editingVideo ? 'Edit Video' : 'Tambah Video Baru'; ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <?php if ($editingVideo): ?>
                                <input type="hidden" name="id" value="<?php echo $editingVideo['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Video</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo $editingVideo ? $editingVideo['title'] : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="url" class="form-label">URL Video (YouTube)</label>
                                <input type="url" class="form-control" id="url" name="url" 
                                       value="<?php echo $editingVideo ? $editingVideo['url'] : ''; ?>" 
                                       placeholder="https://www.youtube.com/watch?v=..." required>
                                <div class="form-text">Masukkan URL YouTube lengkap</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi Video</label>
                                <textarea class="form-control" id="description" name="description" rows="3" required><?php echo $editingVideo ? $editingVideo['description'] : ''; ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                <?php echo $editingVideo ? 'Update Video' : 'Tambah Video'; ?>
                            </button>
                            
                            <?php if ($editingVideo): ?>
                                <a href="video.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Daftar Video -->
                <div class="card">
                    <div class="card-header">
                        <h5>Daftar Video</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($videos)): ?>
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle me-2"></i>Belum ada video yang ditambahkan.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Judul</th>
                                            <th>URL</th>
                                            <th>Deskripsi</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($videos as $index => $item): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td><?php echo htmlspecialchars($item['title']); ?></td>
                                            <td>
                                                <a href="<?php echo $item['url']; ?>" target="_blank" class="text-truncate d-inline-block" style="max-width: 200px;">
                                                    <?php echo htmlspecialchars($item['url']); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars(substr($item['description'], 0, 50)) . '...'; ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($item['created_at'])); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="video.php?edit=<?php echo $item['id']; ?>" class="btn btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="video.php?delete=<?php echo $item['id']; ?>" class="btn btn-danger" 
                                                       onclick="return confirm('Yakin hapus video ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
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