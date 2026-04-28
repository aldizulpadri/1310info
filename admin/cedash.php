<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Agenda.php';
require_once '../classes/Video.php';
require_once '../classes/Gallery.php';
require_once '../classes/Settings.php';
require_once '../classes/Antrian.php';
require_once '../config/config.php';


// Check if user is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$agenda = new Agenda();
$video = new Video();
$gallery = new Gallery();
$antrian = new Antrian();
$message = '';
$totalAgenda = count($agenda->getAll());
$totalVideos = count($video->getAll());
$totalGallery = count($gallery->getAll());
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
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FinFlow Dashboard</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />
    <link rel="stylesheet" href="cedas.css" />
  </head>
  <body>
    <div class="sidebar">
      <div class="logo">
        <h1>bps1310</h1>
      </div>

      <div class="nav-menu">
        <a href="#" class="nav-item active">
          <i class="fas fa-home"></i>
          <span>Dashboard</span>
        </a>
        <a href="#" class="nav-item">
          <i class="fas fa-ticket-alt"></i>
          <span>Tamu</span>
        </a>
        <a href="#" class="nav-item">
          <i class="fas fa-chart-bar"></i>
          <span>Agenda</span>
        </a>
        <a href="#" class="nav-item">
          <i class="fas fa-image"></i>
          <span>galeri</span>
        </a>
        <a href="#" class="nav-item">
          <i class="fas fa-video"></i>
          <span>video</span>
        </a>
        <a href="#" class="nav-item">
          <i class="fas fa-people-line"></i>
          <span>user</span>
        </a>
        <a href="#" class="nav-item">
          <i class="fas fa-life-ring"></i>
          <span>Setting</span>
        </a>
        <a href="#" class="nav-item">
          <i class="fas fa-sign-out-alt"></i>
          <span>logout</span>
        </a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Header -->
      <div class="header">
        <div class="welcome-section">
          <p class="greeting">Good afternoon, Alex,</p>
          <h1 class="welcome-title">Dashboard</h1>
        </div>

        <div class="header-right">
          <div class="notification-bell">
            <i class="fas fa-bell"></i>
            <div class="notification-indicator"></div>
          </div>

          <div class="user-profile">
            <img
              src="https://i.pravatar.cc/100?img=8"
              alt="Alex Morgan"
              class="profile-pic"
            />
          </div>

        </div>
      </div>

      <!-- Dashboard Container -->
      <div class="dashboard-container">
        <!-- Main Dashboard Content -->
        <div class="dashboard-main">
          <!-- Transfer Cards -->
          <div class="transfer-cards">
            <div class="transfer-card">
              <div class="card-icon">
                <i class="fas fa-credit-card"></i>
              </div>
              <p class="card-title"><?php echo "$jumlah_data Orang"; ?></p>
              <h2 class="card-amount">Tamu</h2>
            </div>

            <div class="transfer-card">
              <div class="card-icon">
                <i class="fas fa-chart-bar"></i>
              </div>
              <p class="card-title">External Transfers</p>
              <h2 class="card-amount">Agenda</h2>
            </div>

            <div class="transfer-card">
              <div class="card-icon">
                <i class="fas fa-university"></i>
              </div>
              <p class="card-title"><?php echo $stats['completed']; ?></p>
              <h2 class="card-amount">Pelayanan</h2>
            </div>
          </div>

          <!-- Transaction & Transfer Sections -->
          <div class="transaction-section">
            <div class="transaction-card">
              <h3 class="section-title">Recent Expenses</h3>

              <div class="transaction-item">
                <div class="transaction-icon">
                  <i class="fas fa-hamburger"></i>
                </div>
                <div class="transaction-content">
                  <div class="transaction-title">Dining Out</div>
                  <div class="transaction-time">
                    <i class="far fa-clock"></i> Today, 14:45
                  </div>
                </div>
                <div class="transaction-amount negative">-$78</div>
              </div>

              <div class="transaction-item">
                <div class="transaction-icon">
                  <i class="fas fa-tshirt"></i>
                </div>
                <div class="transaction-content">
                  <div class="transaction-title">Retail Purchase</div>
                  <div class="transaction-time">
                    <i class="far fa-clock"></i> Yesterday, 16:08
                  </div>
                </div>
                <div class="transaction-amount negative">-$125</div>
              </div>
            </div>

            <div class="transaction-card">
              <h3 class="section-title">Your Connections</h3>

              <div class="transaction-item">
                <div class="transaction-icon">
                  <img
                    src="https://i.pravatar.cc/100?img=12"
                    alt="Lisa Johnson"
                  />
                </div>
                <div class="transaction-content">
                  <div class="transaction-title">Lisa Johnson</div>
                  <div class="transaction-time">
                    <i class="far fa-clock"></i> Today, 09:35
                  </div>
                </div>
                <div class="transaction-amount positive">+$85</div>
              </div>

              <div class="transaction-item">
                <div class="transaction-icon">
                  <img
                    src="https://i.pravatar.cc/100?img=11"
                    alt="Michael Torres"
                  />
                </div>
                <div class="transaction-content">
                  <div class="transaction-title">Michael Torres</div>
                  <div class="transaction-time">
                    <i class="far fa-clock"></i> Monday, 17:45
                  </div>
                </div>
                <div class="transaction-amount negative">-$42</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Dashboard Sidebar -->
        <div class="dashboard-sidebar">
          <div class="savings-card">
            <h3 class="savings-title">Monthly Savings</h3>
            <div class="savings-amount">$467.5</div>

            <div class="time-filter">
              <button class="time-option">Daily</button>
              <button class="time-option">Weekly</button>
              <button class="time-option active">Monthly</button>
              <button class="time-option">Annual</button>
            </div>

            <div class="chart-container">
              <svg
                class="chart"
                viewBox="0 0 300 100"
                preserveAspectRatio="none"
              >
                <defs>
                  <linearGradient
                    id="gradientFill"
                    x1="0%"
                    y1="0%"
                    x2="0%"
                    y2="100%"
                  >
                    <stop offset="0%" stop-color="#4270F4" stop-opacity="0.7" />
                    <stop
                      offset="100%"
                      stop-color="#4270F4"
                      stop-opacity="0.1"
                    />
                  </linearGradient>
                </defs>
                <path
                  class="chart-line-path"
                  d="M0,80 C20,70 40,30 60,60 C80,90 100,40 120,30 C140,20 160,50 180,20 C200,30 220,60 240,80 C260,60 280,40 300,60"
                ></path>
                <path
                  class="chart-area"
                  d="M0,80 C20,70 40,30 60,60 C80,90 100,40 120,30 C140,20 160,50 180,20 C200,30 220,60 240,80 C260,60 280,40 300,60 L300,100 L0,100 Z"
                ></path>
                <circle
                  cx="180"
                  cy="20"
                  r="6"
                  fill="#4270F4"
                  stroke="#ffffff"
                  stroke-width="3"
                />
              </svg>
            </div>

            <div class="timeline">
              <div class="month">Oct</div>
              <div class="month">Nov</div>
              <div class="month active">Dec</div>
              <div class="month">Jan</div>
              <div class="month">Feb</div>
              <div class="month">Mar</div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </body>
</html>