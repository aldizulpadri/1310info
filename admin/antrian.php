<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Antrian.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$antrian = new Antrian();
$message = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['process_next'])) {
        $nextAntrian = $antrian->processNext();
        if ($nextAntrian) {
            $message = '<div class="alert alert-success">Antrian ' . $nextAntrian['nomor_antrian'] . ' sedang diproses</div>';
        } else {
            $message = '<div class="alert alert-info">Tidak ada antrian menunggu</div>';
        }
    } elseif (isset($_POST['complete_id'])) {
        if ($antrian->complete($_POST['complete_id'])) {
            $message = '<div class="alert alert-success">Antrian berhasil diselesaikan</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal menyelesaikan antrian</div>';
        }
    } elseif (isset($_POST['skip_id'])) {
        if ($antrian->skip($_POST['skip_id'])) {
            $message = '<div class="alert alert-warning">Antrian dilewati</div>';
        } else {
            $message = '<div class="alert alert-danger">Gagal melewati antrian</div>';
        }
    }
}

// Get data
$waiting = $antrian->getWaiting();
$processing = $antrian->getProcessing();
$completedToday = $antrian->getCompleted(50);
$stats = $antrian->getStats();
$todayStats = $antrian->getTodayStats();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Antrian - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .antrian-card {
            transition: all 0.3s ease;
        }
        .antrian-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .processing-card {
            border: 3px solid #28a745;
            background: #d4edda;
        }
        .number-display {
            font-size: 3rem;
            font-weight: bold;
            text-align: center;
        }
        .action-buttons .btn {
            margin: 2px;
        }
        .stats-card {
            border-left: 4px solid;
        }
        .stats-waiting { border-left-color: #ffc107; }
        .stats-processing { border-left-color: #28a745; }
        .stats-completed { border-left-color: #6c757d; }
        .stats-today { border-left-color: #007bff; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include 'sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Management Antrian</h1>
                    <div>
                        <a href="../lihat-antrian.php" target="_blank" class="btn btn-outline-primary me-2">
                            <i class="fas fa-external-link-alt me-1"></i>Lihat Display
                        </a>
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>

                <?php echo $message; ?>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card stats-card stats-waiting">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0"><?php echo $stats['waiting']; ?></h4>
                                        <p class="text-muted mb-0">Menunggu</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-clock fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card stats-processing">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0"><?php echo $stats['processing']; ?></h4>
                                        <p class="text-muted mb-0">Diproses</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-play-circle fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card stats-completed">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0"><?php echo $stats['completed']; ?></h4>
                                        <p class="text-muted mb-0">Selesai</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-check-circle fa-2x text-secondary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card stats-today">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0"><?php echo $todayStats['total_today'] ?? 0; ?></h4>
                                        <p class="text-muted mb-0">Hari Ini</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-calendar-day fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Process Next & Current -->
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Kontrol Antrian</h5>
                            </div>
                            <div class="card-body">
                                <!-- Process Next Button -->
                                <form method="POST" class="mb-4">
                                    <button type="submit" name="process_next" class="btn btn-success btn-lg w-100">
                                        <i class="fas fa-forward me-2"></i>Panggil Antrian Berikutnya
                                    </button>
                                </form>

                                <!-- Current Processing -->
                                <?php if ($processing): ?>
                                <div class="card processing-card">
                                    <div class="card-body text-center">
                                        <h5>SEDANG DIPROSES</h5>
                                        <div class="number-display text-success"><?php echo $processing['nomor_antrian']; ?></div>
                                        <p class="mb-1"><strong><?php echo $processing['name']; ?></strong></p>
                                        <p class="mb-2 text-muted"><?php echo $processing['purpose']; ?></p>
                                        <div class="action-buttons">
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="complete_id" value="<?php echo $processing['id']; ?>">
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-check me-1"></i>Selesai
                                                </button>
                                            </form>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="skip_id" value="<?php echo $processing['id']; ?>">
                                                <button type="submit" class="btn btn-warning btn-sm" 
                                                        onclick="return confirm('Lewati antrian ini?')">
                                                    <i class="fas fa-step-forward me-1"></i>Lewati
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php else: ?>
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Tidak ada antrian yang sedang diproses
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Waiting List -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Antrian Menunggu</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($waiting)): ?>
                                    <div class="alert alert-success text-center">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Tidak ada antrian menunggu. Semua telah dilayani!
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-warning">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Nomor</th>
                                                    <th>Nama</th>
                                                    <th>Keperluan</th>
                                                    <th>Waktu Ambil</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($waiting as $index => $item): ?>
                                                <tr>
                                                    <td><?php echo $index + 1; ?></td>
                                                    <td>
                                                        <span class="badge bg-primary fs-6"><?php echo $item['nomor_antrian']; ?></span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($item['purpose']); ?></td>
                                                    <td><?php echo date('H:i', strtotime($item['created_at'])); ?></td>
                                                    <td>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="complete_id" value="<?php echo $item['id']; ?>">
                                                            <button type="submit" class="btn btn-success btn-sm" 
                                                                    onclick="return confirm('Langsung selesaikan antrian <?php echo $item['nomor_antrian']; ?>?')">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Recently Completed -->
                        <div class="card mt-4">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Antrian Selesai Hari Ini</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($completedToday)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Belum ada antrian yang selesai hari ini
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Nomor</th>
                                                    <th>Nama</th>
                                                    <th>Keperluan</th>
                                                    <th>Waktu Selesai</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($completedToday as $item): ?>
                                                <tr>
                                                    <td><span class="badge bg-secondary"><?php echo $item['nomor_antrian']; ?></span></td>
                                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($item['purpose']); ?></td>
                                                    <td><?php echo date('H:i', strtotime($item['updated_at'])); ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto refresh every 30 seconds
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>