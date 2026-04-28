<?php
session_start();

// Perbaiki path - gunakan ../ karena file ada di folder admin
require_once '../config/config.php';

// Cek login jika diperlukan (opsional untuk halaman antrian publik)
// if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
//     header('Location: login.php');
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrian - <?php echo Config::getSATKER(); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            border-radius: 16px;
            max-width: 500px;
            width: 90%;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .search-result {
            max-height: 300px;
            overflow-y: auto;
        }
        .search-result-item {
            cursor: pointer;
            transition: background 0.2s;
        }
        .search-result-item:hover {
            background: #e0f2fe;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl p-6 text-white mb-6">
                <h1 class="text-2xl font-bold flex items-center gap-2">
                    <i class="fas fa-ticket-alt"></i>
                    Sistem Antrian Pelayanan
                </h1>
                <p class="text-blue-100 mt-1"><?php echo Config::getSATKER(); ?></p>
            </div>
            
            <!-- Tombol Ambil Antrian -->
            <div class="text-center mb-8">
                <button onclick="openPopup()" 
                        class="bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-8 rounded-xl text-xl transition transform hover:scale-105 shadow-lg">
                    <i class="fas fa-hand-paper mr-2"></i>
                    Ambil Antrian
                </button>
            </div>
            
            <!-- Status Antrian -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-yellow-50 rounded-xl p-4 border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-700 text-sm">Menunggu</p>
                            <p id="waiting-count" class="text-3xl font-bold text-yellow-600">0</p>
                        </div>
                        <i class="fas fa-clock text-yellow-500 text-3xl"></i>
                    </div>
                </div>
                <div class="bg-blue-50 rounded-xl p-4 border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-700 text-sm">Diproses</p>
                            <p id="processing-count" class="text-3xl font-bold text-blue-600">0</p>
                        </div>
                        <i class="fas fa-spinner text-blue-500 text-3xl"></i>
                    </div>
                </div>
                <div class="bg-green-50 rounded-xl p-4 border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-700 text-sm">Selesai</p>
                            <p id="completed-count" class="text-3xl font-bold text-green-600">0</p>
                        </div>
                        <i class="fas fa-check-circle text-green-500 text-3xl"></i>
                    </div>
                </div>
            </div>
            
            <!-- Daftar Antrian -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-3 border-b">
                    <h2 class="font-semibold text-gray-700">Antrian Saat Ini</h2>
                </div>
                <div id="queue-list" class="divide-y">
                    <div class="p-6 text-center text-gray-500">Memuat data...</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Popup -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-user-plus text-blue-500 mr-2"></i>
                        Ambil Antrian
                    </h2>
                    <button onclick="closePopup()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Pencarian Nama -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Nama / Masukkan Nama</label>
                    <input type="text" id="search-name" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Ketik nama atau cari dari daftar..."
                           autocomplete="off">
                    <div id="search-results" class="search-result mt-2 hidden border rounded-lg"></div>
                </div>
                
                <!-- Keperluan -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keperluan</label>
                    <select id="purpose" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="Pelayanan Statistik">Pelayanan Statistik</option>
                        <option value="Konsultasi Data">Konsultasi Data</option>
                        <option value="Permohonan Data">Permohonan Data</option>
                        <option value="Pengaduan">Pengaduan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                
                <button onclick="ambilAntrian()" 
                        class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-2">
                    <i class="fas fa-ticket-alt"></i>
                    Ambil Antrian
                </button>
            </div>
        </div>
    </div>
    
    <script>
        let namaData = [];
        
        // Load data dari Google Spreadsheet
        function loadNamaData() {
            $.ajax({
                url: '../api/get_tamu_from_csv.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        namaData = response.data;
                        console.log('Data loaded:', namaData.length + ' records');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading data:', error);
                }
            });
        }
        
        // Pencarian nama
        $('#search-name').on('input', function() {
            const keyword = $(this).val().toLowerCase();
            if (keyword.length < 2) {
                $('#search-results').addClass('hidden');
                return;
            }
            
            const filtered = namaData.filter(item => 
                item.nama.toLowerCase().includes(keyword)
            ).slice(0, 10);
            
            if (filtered.length > 0) {
                let html = '<div class="bg-white border rounded-lg shadow-sm">';
                filtered.forEach(item => {
                    html += `<div class="search-result-item p-3 border-b hover:bg-blue-50" 
                                   onclick="selectName('${item.nama.replace(/'/g, "\\'")}', '${(item.keperluan || '').replace(/'/g, "\\'")}')">
                                <div class="font-medium">${item.nama}</div>
                                <div class="text-xs text-gray-500">Keperluan: ${item.keperluan || '-'}</div>
                            </div>`;
                });
                html += '</div>';
                $('#search-results').html(html).removeClass('hidden');
            } else {
                $('#search-results').addClass('hidden');
            }
        });
        
        function selectName(name, purpose) {
            $('#search-name').val(name);
            if (purpose && purpose !== '') {
                $('#purpose').val(purpose);
            }
            $('#search-results').addClass('hidden');
        }
        
        function openPopup() {
            $('#modal').css('display', 'flex');
            $('#search-name').focus();
            loadNamaData();
        }
        
        function closePopup() {
            $('#modal').hide();
            $('#search-name').val('');
            $('#search-results').addClass('hidden');
        }
        
        function ambilAntrian() {
            const name = $('#search-name').val().trim();
            const purpose = $('#purpose').val();
            
            if (!name) {
                alert('Silakan masukkan nama');
                return;
            }
            
            $.ajax({
                url: '../api/save_antrian.php',
                type: 'POST',
                data: JSON.stringify({ name: name, purpose: purpose }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(`Antrian berhasil!\nNomor Antrian: ${response.nomor_antrian}\nNama: ${response.name}`);
                        closePopup();
                        loadQueueData();
                    } else {
                        alert('Gagal: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                    console.error(error);
                }
            });
        }
        
        function loadQueueData() {
            $.ajax({
                url: '../api/get_queue.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#waiting-count').text(data.waiting?.length || 0);
                    $('#processing-count').text(data.processing?.length || 0);
                    $('#completed-count').text(data.completed?.length || 0);
                    
                    let html = '';
                    
                    if (data.processing && data.processing.length > 0) {
                        html += '<div class="bg-blue-50 p-3"><h3 class="font-semibold text-blue-800">Sedang Diproses</h3></div>';
                        data.processing.forEach(item => {
                            html += `<div class="p-4 border-b bg-blue-50/50">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <span class="font-bold text-blue-600">#${item.nomor_antrian}</span>
                                                <span class="ml-3 font-medium">${escapeHtml(item.name)}</span>
                                                <p class="text-sm text-gray-500">${escapeHtml(item.purpose)}</p>
                                            </div>
                                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">Diproses</span>
                                        </div>
                                    </div>`;
                        });
                    }
                    
                    if (data.waiting && data.waiting.length > 0) {
                        html += '<div class="bg-yellow-50 p-3"><h3 class="font-semibold text-yellow-800">Menunggu</h3></div>';
                        data.waiting.forEach(item => {
                            html += `<div class="p-4 border-b">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <span class="font-bold text-yellow-600">#${item.nomor_antrian}</span>
                                                <span class="ml-3">${escapeHtml(item.name)}</span>
                                                <p class="text-sm text-gray-500">${escapeHtml(item.purpose)}</p>
                                            </div>
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">Menunggu</span>
                                        </div>
                                    </div>`;
                        });
                    }
                    
                    if (data.completed && data.completed.length > 0) {
                        html += '<div class="bg-green-50 p-3"><h3 class="font-semibold text-green-800">Selesai</h3></div>';
                        data.completed.forEach(item => {
                            html += `<div class="p-4 border-b">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <span class="font-bold text-green-600">#${item.nomor_antrian}</span>
                                                <span class="ml-3">${escapeHtml(item.name)}</span>
                                                <p class="text-sm text-gray-500">${escapeHtml(item.purpose)}</p>
                                            </div>
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Selesai</span>
                                        </div>
                                    </div>`;
                        });
                    }
                    
                    if (html === '') {
                        html = '<div class="p-6 text-center text-gray-500">Belum ada antrian</div>';
                    }
                    
                    $('#queue-list').html(html);
                },
                error: function() {
                    $('#queue-list').html('<div class="p-6 text-center text-red-500">Gagal memuat data</div>');
                }
            });
        }
        
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
        
        // Auto refresh setiap 5 detik
        loadQueueData();
        setInterval(loadQueueData, 5000);
        
        // Close modal with ESC key
        $(document).keyup(function(e) {
            if (e.key === "Escape") {
                closePopup();
            }
        });
    </script>
</body>
</html>