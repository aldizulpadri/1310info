<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Agenda.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$agenda = new Agenda();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        // Delete agenda
        if ($agenda->delete($_POST['delete_id'])) {
            $message = '<div class="alert alert-success">Agenda berhasil dihapus</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal menghapus agenda</div>';
        }
    } else {
        $data = [
            'title' => $_POST['title'],
            'description' => $_POST['description'],
            'event_date' => $_POST['event_date'],
            'location' => $_POST['location']
        ];
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            // Update agenda
            if ($agenda->update($_POST['id'], $data)) {
                $message = '<div class="alert alert-success">Agenda berhasil diupdate</div>';
            } else {
                $message = '<div class="alert alert-danger">Gagal mengupdate agenda</div>';
            }
        } else {
            // Create new agenda
            if ($agenda->create($data)) {
                $message = '<div class="alert alert-success">Agenda berhasil ditambahkan</div>';
            } else {
                $message = '<div class="alert alert-danger">Gagal menambahkan agenda</div>';
            }
        }
    }
}

$agendas = $agenda->getAll();
$editingAgenda = null;

if (isset($_GET['edit'])) {
    $editingAgenda = $agenda->getById($_GET['edit']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Agenda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar (sama seperti dashboard) -->
            <?php include 'sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Kelola Agenda</h1>
                </div>

                <?php echo $message; ?>

                <!-- Form Agenda -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><?php echo $editingAgenda ? 'Edit Agenda' : 'Tambah Agenda Baru'; ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <?php if ($editingAgenda): ?>
                                <input type="hidden" name="id" value="<?php echo $editingAgenda['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Agenda</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo $editingAgenda ? $editingAgenda['title'] : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="description" name="description" rows="3" required>
                                    <?php echo $editingAgenda ? $editingAgenda['description'] : ''; ?>
                                </textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="event_date" class="form-label">Tanggal Event</label>
                                        <input type="date" class="form-control" id="event_date" name="event_date" 
                                               value="<?php echo $editingAgenda ? $editingAgenda['event_date'] : ''; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="location" class="form-label">Lokasi</label>
                                        <input type="text" class="form-control" id="location" name="location" 
                                               value="<?php echo $editingAgenda ? $editingAgenda['location'] : ''; ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <?php echo $editingAgenda ? 'Update Agenda' : 'Tambah Agenda'; ?>
                            </button>
                            
                            <?php if ($editingAgenda): ?>
                                <a href="agenda.php" class="btn btn-secondary">Batal</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Daftar Agenda -->
                <div class="card">
                    <div class="card-header">
                        <h5>Daftar Agenda</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Judul</th>
                                        <th>Tanggal</th>
                                        <th>Lokasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($agendas as $index => $item): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo $item['title']; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($item['event_date'])); ?></td>
                                        <td><?php echo $item['location']; ?></td>
                                        <td>
                                            <a href="agenda.php?edit=<?php echo $item['id']; ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus agenda?')">
                                                <input type="hidden" name="delete_id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>