<?php
// File: admin/sidebar.php
// Sidebar component for admin pages
?>
<!-- Sidebar -->
<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse" style="min-height: 100vh;">
    <div class="position-sticky pt-3">
        <div class="text-center mb-4">
            <div class="text-white p-3">
                <i class="fas fa-user-circle fa-3x mb-3"><a href="http://localhost/1310/"></i>
                <h5 class="mb-1">Administrator</h5>
                <small class="text-muted"><?php echo $_SESSION['admin_username'] ?? 'Admin'; ?></small>
            </div>
        </div>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active bg-primary' : ''; ?>" 
                   href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
            </li>
            <!-- Tambahkan ini di dalam ul nav flex-column -->
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'antrian.php' ? 'active bg-primary' : ''; ?>" 
                href="antrian.php">
                    <i class="fas fa-ticket-alt me-2"></i>
                    Management Antrian
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'agenda.php' ? 'active bg-primary' : ''; ?>" 
                   href="agenda.php">
                    <i class="fas fa-calendar me-2"></i>
                    Agenda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'video.php' ? 'active bg-primary' : ''; ?>" 
                   href="video.php">
                    <i class="fas fa-video me-2"></i>
                    Video
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active bg-primary' : ''; ?>" 
                   href="gallery.php">
                    <i class="fas fa-images me-2"></i>
                    Gallery
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active bg-primary' : ''; ?>" 
                   href="settings.php">
                    <i class="fas fa-cog me-2"></i>
                    Settings
                </a>
            </li>
            <li class="nav-item mt-4">
                <a class="nav-link text-white bg-danger" href="logout.php" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </a>
            </li>
        </ul>
        
        <div class="mt-5 p-3 text-center">
            <small class="text-muted">
                &copy; <?php echo date('Y'); ?> BPS Solok Selatan<br>
                Sistem Management
            </small>
        </div>
    </div>
</nav>