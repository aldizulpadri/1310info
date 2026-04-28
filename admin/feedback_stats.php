<?php
// File: admin/feedback_stats.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Silakan login terlebih dahulu</div>';
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/QRManager.php';

$database = new Database();
$db = $database->getConnection();
$qrManager = new QRManager($db);

$allFeedback = $qrManager->getAllFeedback();
$stats = ['senang' => 0, 'biasa' => 0, 'sedih' => 0];

foreach ($allFeedback as $fb) {
    $stats[$fb['feedback_type']]++;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Statistik Feedback - BPS Solok Selatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .chart-container {
            max-width: 350px;
            margin: 0 auto;
            padding: 20px;
        }
        canvas {
            max-height: 300px;
            width: 100% !important;
        }
        @media (max-width: 640px) {
            .chart-container {
                max-width: 250px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
<div class="fade-in">
    <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-chart-line text-blue-600 mr-2"></i>
            Statistik Feedback
        </h1>
        <button onclick="location.reload()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            <i class="fas fa-sync-alt mr-2"></i>Refresh
        </button>
    </div>
    
    <!-- Stat Card -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl shadow p-5 text-center border border-green-200">
            <i class="far fa-smile-wink text-green-500 text-5xl mb-3"></i>
            <p class="text-3xl font-bold text-green-600"><?php echo $stats['senang']; ?></p>
            <p class="text-gray-600 font-medium">Senang</p>
            <p class="text-xs text-gray-400 mt-2">Pelayanan memuaskan</p>
        </div>
        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl shadow p-5 text-center border border-yellow-200">
            <i class="far fa-meh text-yellow-500 text-5xl mb-3"></i>
            <p class="text-3xl font-bold text-yellow-600"><?php echo $stats['biasa']; ?></p>
            <p class="text-gray-600 font-medium">Biasa</p>
            <p class="text-xs text-gray-400 mt-2">Cukup memuaskan</p>
        </div>
        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl shadow p-5 text-center border border-red-200">
            <i class="far fa-frown text-red-500 text-5xl mb-3"></i>
            <p class="text-3xl font-bold text-red-600"><?php echo $stats['sedih']; ?></p>
            <p class="text-gray-600 font-medium">Sedih</p>
            <p class="text-xs text-gray-400 mt-2">Perlu evaluasi</p>
        </div>
    </div>
    
    <!-- Chart Container - Diperkecil -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 text-center">
            <i class="fas fa-chart-pie text-blue-500 mr-2"></i>
            Ringkasan Kepuasan Pelayanan
        </h3>
        <div class="chart-container">
            <canvas id="feedbackChart"></canvas>
        </div>
        <?php if (array_sum($stats) > 0): ?>
            <div class="text-center text-sm text-gray-500 mt-4">
                Total feedback: <strong><?php echo array_sum($stats); ?></strong> responden
            </div>
        <?php else: ?>
            <div class="text-center text-sm text-gray-500 mt-4">
                Belum ada feedback yang masuk
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Detail Feedback -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-list text-blue-500 mr-2"></i>
                Detail Feedback
            </h3>
            <p class="text-sm text-gray-500 mt-1">Total <?php echo count($allFeedback); ?> feedback</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Antrian</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Feedback</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Komentar</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($allFeedback)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-3xl mb-2 block"></i>
                                Belum ada feedback yang masuk
                             </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($allFeedback as $fb): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo date('d/m/Y H:i', strtotime($fb['created_at'])); ?></td>
                            <td class="px-6 py-4 text-sm font-mono text-gray-600"><?php echo htmlspecialchars($fb['nomor_antrian']); ?></td>
                 
                            <td class="px-6 py-4">
                                <?php
                                $badges = [
                                    'senang' => '<span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full bg-green-100 text-green-800"><i class="far fa-smile-wink"></i> Senang</span>',
                                    'biasa' => '<span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800"><i class="far fa-meh"></i> Biasa</span>',
                                    'sedih' => '<span class="inline-flex items-center gap-1 px-2 py-1 text-xs rounded-full bg-red-100 text-red-800"><i class="far fa-frown"></i> Sedih</span>'
                                ];
                                echo $badges[$fb['feedback_type']] ?? '-';
                                ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-md break-words">
                                <?php echo !empty($fb['feedback_text']) ? nl2br(htmlspecialchars($fb['feedback_text'])) : '<span class="text-gray-400 italic">Tidak ada komentar</span>'; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const total = <?php echo array_sum($stats); ?>;
    
    if (total > 0) {
        const ctx = document.getElementById('feedbackChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Senang', 'Biasa', 'Sedih'],
                datasets: [{
                    data: [<?php echo $stats['senang']; ?>, <?php echo $stats['biasa']; ?>, <?php echo $stats['sedih']; ?>],
                    backgroundColor: ['#22c55e', '#eab308', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 12 },
                            padding: 15
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percent = total > 0 ? Math.round((value / total) * 100) : 0;
                                return `${label}: ${value} (${percent}%)`;
                            }
                        }
                    }
                },
                cutout: '60%'
            }
        });
    }
});
</script>
</body>
</html>