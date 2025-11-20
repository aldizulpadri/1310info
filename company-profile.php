<?php
require_once 'config/database.php';
require_once 'classes/Database.php';
require_once 'classes/BaseModel.php';
require_once 'classes/Agenda.php';
require_once 'classes/Video.php';
require_once 'classes/Gallery.php';
require_once 'classes/Settings.php';

$agenda = new Agenda();
$video = new Video();
$gallery = new Gallery();
$settings = new Settings();

$upcomingEvents = $agenda->getUpcomingEvents(3);
$videos = $video->getAll();
$featuredImages = $settings->getFeaturedImages();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile - Sistem Antrian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/images/hero-bg.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
        }
        .featured-image {
            height: 300px;
            object-fit: cover;
            width: 100%;
        }
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-building me-2"></i>Company Name
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white" href="admin/login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Selamat Datang di Perusahaan Kami</h1>
            <p class="lead">Melayani dengan profesionalisme dan dedikasi terbaik</p>
            <a href="#about" class="btn btn-primary btn-lg mt-3">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <!-- Featured Images -->
    <?php if (!empty($featuredImages)): ?>
    <section id="gallery" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Galeri Kami</h2>
            <div class="row">
                <?php foreach ($featuredImages as $image): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="<?php echo $image['image_path']; ?>" class="card-img-top featured-image" alt="<?php echo $image['title']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $image['title']; ?></h5>
                            <p class="card-text"><?php echo $image['description']; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Upcoming Events -->
    <?php if (!empty($upcomingEvents)): ?>
    <section id="events" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Agenda Mendatang</h2>
            <div class="row">
                <?php foreach ($upcomingEvents as $event): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $event['title']; ?></h5>
                            <p class="card-text"><?php echo $event['description']; ?></p>
                            <p class="text-muted">
                                <i class="fas fa-calendar me-2"></i>
                                <?php echo date('d F Y', strtotime($event['event_date'])); ?>
                            </p>
                            <p class="text-muted">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <?php echo $event['location']; ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Videos -->
    <?php if (!empty($videos)): ?>
    <section id="videos" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Video Perusahaan</h2>
            <div class="row">
                <?php foreach ($videos as $vid): ?>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="video-container">
                            <?php
                            // Convert YouTube URL to embed URL
                            $embedUrl = str_replace('watch?v=', 'embed/', $vid['url']);
                            ?>
                            <iframe src="<?php echo $embedUrl; ?>" frameborder="0" allowfullscreen></iframe>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $vid['title']; ?></h5>
                            <p class="card-text"><?php echo $vid['description']; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>&copy; 2025 Company Name. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>