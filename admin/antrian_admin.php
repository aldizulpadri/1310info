<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Antrian - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold mb-6">Kelola Antrian</h1>
            
            <div id="queue-list" class="bg-white rounded-xl shadow-lg overflow-hidden"></div>
        </div>
    </div>
    
    <script>
        function loadQueueData() {
            $.ajax({
                url: '../api/get_queue.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    let html = '';
                    
                    // Waiting
                    if (data.waiting && data.waiting.length > 0) {
                        html += '<div class="bg-yellow-50 p-3 border-b"><h3 class="font-semibold text-yellow-800">Menunggu</h3></div>';
                        data.waiting.forEach(item => {
                            html += `<div class="p-4 border-b flex justify-between items-center" id="waiting-${item.id}">
                                        <div>
                                            <span class="font-bold text-yellow-600">#${item.nomor_antrian}</span>
                                            <span class="ml-3">${item.name}</span>
                                            <p class="text-sm text-gray-500">${item.purpose}</p>
                                        </div>
                                        <button onclick="updateStatus(${item.id}, 'process')" 
                                                class="bg-blue-500 text-white px-4 py-1 rounded-lg hover:bg-blue-600">
                                            Proses
                                        </button>
                                    </div>`;
                        });
                    }
                    
                    // Processing
                    if (data.processing && data.processing.length > 0) {
                        html += '<div class="bg-blue-50 p-3 border-b"><h3 class="font-semibold text-blue-800">Sedang Diproses</h3></div>';
                        data.processing.forEach(item => {
                            html += `<div class="p-4 border-b flex justify-between items-center" id="processing-${item.id}">
                                        <div>
                                            <span class="font-bold text-blue-600">#${item.nomor_antrian}</span>
                                            <span class="ml-3">${item.name}</span>
                                            <p class="text-sm text-gray-500">${item.purpose}</p>
                                        </div>
                                        <button onclick="updateStatus(${item.id}, 'complete')" 
                                                class="bg-green-500 text-white px-4 py-1 rounded-lg hover:bg-green-600">
                                            Selesai
                                        </button>
                                    </div>`;
                        });
                    }
                    
                    // Completed
                    if (data.completed && data.completed.length > 0) {
                        html += '<div class="bg-green-50 p-3 border-b"><h3 class="font-semibold text-green-800">Selesai</h3></div>';
                        data.completed.forEach(item => {
                            html += `<div class="p-4 border-b flex justify-between items-center">
                                        <div>
                                            <span class="font-bold text-green-600">#${item.nomor_antrian}</span>
                                            <span class="ml-3">${item.name}</span>
                                            <p class="text-sm text-gray-500">${item.purpose}</p>
                                        </div>
                                        <span class="text-green-600"><i class="fas fa-check-circle"></i> Selesai</span>
                                    </div>`;
                        });
                    }
                    
                    if (html === '') {
                        html = '<div class="p-6 text-center text-gray-500">Belum ada antrian</div>';
                    }
                    
                    $('#queue-list').html(html);
                }
            });
        }
        
        function updateStatus(id, action) {
            $.ajax({
                url: '../api/update_queue.php',
                type: 'POST',
                data: JSON.stringify({ id: id, action: action }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        loadQueueData();
                    } else {
                        alert('Gagal: ' + response.message);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan');
                }
            });
        }
        
        loadQueueData();
        setInterval(loadQueueData, 5000);
    </script>
</body>
</html>