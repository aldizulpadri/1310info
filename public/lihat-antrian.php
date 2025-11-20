<?php
// Update path require_once
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Antrian.php';

$antrian = new Antrian();

$waiting = $antrian->getWaiting();
$processing = $antrian->getProcessing();
$completed = $antrian->getCompleted(5);
$stats = $antrian->getStats();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Antrian - <?php echo Config::SATKER;?></title>
    <link rel="icon" href="assets/images/bps.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .antrian-display {
            background: linear-gradient(135deg, #667eea 0%, #30da5bff 100%);
            min-height: 100vh;
            padding: 30px 0;
        }
        .display-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .current-display {
            background: #ffc107;
            color: #000;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            margin-bottom: 30px;
        }
        .antrian-list {
            max-height: 400px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="./../index.php">
                <i class="fas fa-building me-2"></i>PST <?php echo Config::SATKER;?>
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ambil-antrian.php">Ambil Antrian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="lihat-antrian.php">Lihat Antrian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="antrian-display">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="display-card">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h2 class="mb-0"><i class="fas fa-desktop me-2"></i>DISPLAY ANTRIAN</h2>
                            <p class="mb-0">Monitor Antrian Real-time</p>
                        </div>
                        
                        <div class="card-body p-4">
                            <!-- Current Processing -->
                            <div class="current-display">
                                <h4>SEDANG DILAYANI</h4>
                                <?php if ($processing): ?>
                                    <div class="display-1 fw-bold text-primary"><?php echo $processing['nomor_antrian']; ?></div>
                                    <h5><?php echo $processing['name']; ?></h5>
                                    <p class="mb-0"><?php echo $processing['purpose']; ?></p>
                                <?php else: ?>
                                    <div class="display-4">---</div>
                                    <p>Tidak ada antrian yang sedang diproses</p>
                                <?php endif; ?>
                            </div>

                            <!-- Konten lihat antrian (sama seperti sebelumnya) -->
                            <!-- ... -->
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto refresh every 10 seconds
        setTimeout(function() {
            location.reload();
        }, 10000);
    </script>
</body>
</html>