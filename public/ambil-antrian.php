<?php
// Update path require_once
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Antrian.php';

$antrian = new Antrian();
$message = '';
$nomorAntrian = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'purpose' => $_POST['purpose']
    ];
    
    $nomorAntrian = $antrian->create($data);
    
    if ($nomorAntrian) {
        $message = 'success';
    } else {
        $message = 'error';
    }
}

$waitingCount = count($antrian->getWaiting());
$processing = $antrian->getProcessing();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/images/bps.png" type="image/x-icon">
    <title>Ambil Antrian - <?php echo Atur::SATKER;?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .antrian-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 50px 0;
        }
        .antrian-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .antrian-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .antrian-number {
            font-size: 4rem;
            font-weight: bold;
            color: #28a745;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-building me-2"></i>PST <?php echo Atur::SATKER;?>
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="ambil-antrian.php">Ambil Antrian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="lihat-antrian.php">Lihat Antrian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten ambil antrian (sama seperti sebelumnya) -->
    <section class="antrian-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="antrian-card">
                        <div class="antrian-header">
                            <h1><i class="fas fa-ticket-alt me-2"></i>SISTEM ANTRIAN</h1>
                            <p class="mb-0">Ambil nomor antrian untuk layanan kami</p>
                        </div>
                        
                        <div class="card-body p-4">
                            <?php if ($message === 'success'): ?>
                            <!-- Tampilan Sukses -->
                            <div class="text-center py-4">
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle fa-3x mb-3"></i>
                                    <h3>Antrian Berhasil Diambil!</h3>
                                </div>
                                
                                <div class="antrian-number"><?php echo $nomorAntrian; ?></div>
                                <p class="lead">Simpan nomor antrian Anda</p>
                                
                                <div class="info-box">
                                    <h5>Informasi Antrian</h5>
                                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($_POST['name']); ?></p>
                                    <p><strong>Keperluan:</strong> <?php echo htmlspecialchars($_POST['purpose']); ?></p>
                                    <p><strong>Antrian Dilayani:</strong> <?php echo $waitingCount; ?> orang menunggu</p>
                                </div>
                                
                                <div class="mt-4">
                                    <a href="ambil-antrian.php" class="btn btn-primary me-2">
                                        <i class="fas fa-plus me-1"></i>Ambil Antrian Lagi
                                    </a>
                                    <a href="lihat-antrian.php" class="btn btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i>Lihat Antrian
                                    </a>
                                </div>
                            </div>
                            
                            <?php else: ?>
                            <!-- Form Ambil Antrian -->
                            <?php if ($message === 'error'): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Terjadi kesalahan. Silakan coba lagi.
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">
                                                <i class="fas fa-user me-2"></i>Nama Lengkap
                                            </label>
                                            <input type="text" class="form-control form-control-lg" 
                                                   id="name" name="name" required 
                                                   placeholder="Masukkan nama lengkap">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="purpose" class="form-label">
                                                <i class="fas fa-bullseye me-2"></i>Keperluan
                                            </label>
                                            <select class="form-select form-select-lg" id="purpose" name="purpose" required>
                                                <option value="">Pilih Keperluan</option>
                                                <option value="Konsultasi">Konsultasi</option>
                                                <option value="Permintaan Data">Permintaan Data</option>
                                                <option value="Pengaduan">Pengaduan</option>
                                                <option value="Layanan Umum">Layanan Umum</option>
                                                <option value="Lainnya">Lainnya</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="current-antrian mb-4">
                                    <h5><i class="fas fa-user-clock me-2"></i>Status Antrian Saat Ini</h5>
                                    <?php if ($processing): ?>
                                        <div class="display-6 text-primary"><?php echo $processing['nomor_antrian']; ?></div>
                                        <p class="mb-1">Sedang diproses</p>
                                        <small class="text-muted"><?php echo $processing['name']; ?> - <?php echo $processing['purpose']; ?></small>
                                    <?php else: ?>
                                        <p class="mb-0">Tidak ada antrian yang sedang diproses</p>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="info-box mb-4">
                                    <h6><i class="fas fa-info-circle me-2"></i>Informasi</h6>
                                    <ul class="mb-0">
                                        <li>Antrian menunggu: <strong><?php echo $waitingCount; ?> orang</strong></li>
                                        <li>Pastikan data yang diisi benar</li>
                                        <li>Simpan nomor antrian yang diberikan</li>
                                        <li>Perhatikan panggilan nomor antrian</li>
                                    </ul>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-ticket-alt me-2"></i>Ambil Nomor Antrian
                                    </button>
                                </div>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>