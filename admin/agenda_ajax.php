<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Silakan login terlebih dahulu</div>';
    exit();
}

require_once '../config/config.php';
require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Agenda.php';

if (!class_exists('Agenda')) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Error: Class Agenda tidak ditemukan</div>';
    exit();
}

// Buat koneksi database
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Koneksi database gagal</div>';
    exit();
}

// Instansiasi Agenda dengan parameter $db
$agenda = new Agenda($db);
$agendas = $agenda->getAll();
$editingAgenda = null;

if (isset($_GET['edit'])) {
    $editingAgenda = $agenda->getById(intval($_GET['edit']));
}
?>

<div class="fade-in">
    <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Agenda</h1>
    </div>

    <div id="alert-message"></div>

    <!-- Form Agenda -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 mb-6 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/40">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-calendar-alt text-blue-500 mr-2"></i>
                <?php echo $editingAgenda ? 'Edit Agenda' : 'Tambah Agenda Baru'; ?>
            </h5>
        </div>
        <div class="p-6">
            <form id="agenda-form" method="POST">
                <?php if ($editingAgenda): ?>
                    <input type="hidden" name="id" value="<?php echo $editingAgenda['id']; ?>">
                <?php endif; ?>
                
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Agenda *</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                           id="title" name="title" value="<?php echo $editingAgenda ? htmlspecialchars($editingAgenda['title']) : ''; ?>" required>
                </div>
                
                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                    <textarea class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                              id="description" name="description" rows="3" required><?php echo $editingAgenda ? htmlspecialchars($editingAgenda['description']) : ''; ?></textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label for="event_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Event *</label>
                        <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                               id="event_date" name="event_date" value="<?php echo $editingAgenda ? $editingAgenda['event_date'] : ''; ?>" required>
                    </div>
                    
                    <div>
                        <label for="jam" class="block text-sm font-medium text-gray-700 mb-2">Jam Agenda</label>
                        <input type="time" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                               id="jam" name="jam" value="<?php echo $editingAgenda && isset($editingAgenda['jam']) ? $editingAgenda['jam'] : ''; ?>">
                    </div>
                    
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Lokasi *</label>
                        <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                               id="location" name="location" value="<?php echo $editingAgenda ? htmlspecialchars($editingAgenda['location']) : ''; ?>" required>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        <?php echo $editingAgenda ? 'Update Agenda' : 'Tambah Agenda'; ?>
                    </button>
                    
                    <?php if ($editingAgenda): ?>
                        <a href="#" onclick="loadContent('agenda_ajax.php'); return false;" 
                           class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            <i class="fas fa-times mr-2"></i>Batal
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Agenda -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/40">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-list text-blue-500 mr-2"></i>
                Daftar Agenda
            </h5>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (empty($agendas)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada agenda</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($agendas as $index => $item): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $index + 1; ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($item['title']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo date('d/m/Y', strtotime($item['event_date'])); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo isset($item['jam']) && $item['jam'] ? $item['jam'] : '-'; ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($item['location']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="#" onclick="loadContent('agenda_ajax.php?edit=<?php echo $item['id']; ?>'); return false;" 
                                       class="text-yellow-600 hover:text-yellow-900 mr-3">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="#" onclick="deleteAgenda(<?php echo $item['id']; ?>); return false;" 
                                       class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#agenda-form').off('submit').on('submit', function(e) {
        e.preventDefault();
        
        $('#loading').removeClass('hidden');
        
        var formData = $(this).serialize();
        
        $.ajax({
            url: 'agenda_process.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                $('#loading').addClass('hidden');
                
                if (response.success) {
                    $('#alert-message').html(`
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                    
                    setTimeout(function() {
                        if (typeof loadContent === 'function') {
                            loadContent('agenda_ajax.php');
                        } else {
                            location.reload();
                        }
                    }, 1000);
                } else {
                    $('#alert-message').html(`
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-exclamation-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                    setTimeout(function() {
                        $('#alert-message').fadeOut();
                    }, 3000);
                }
            },
            error: function(xhr, status, error) {
                $('#loading').addClass('hidden');
                $('#alert-message').html(`
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i> Error: ${error}
                    </div>
                `);
            }
        });
    });
});

function deleteAgenda(id) {
    if (confirm('Yakin ingin menghapus agenda ini?')) {
        $('#loading').removeClass('hidden');
        
        $.ajax({
            url: 'agenda_process.php',
            type: 'POST',
            data: {delete_id: id},
            dataType: 'json',
            success: function(response) {
                $('#loading').addClass('hidden');
                
                if (response.success) {
                    $('#alert-message').html(`
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                    
                    setTimeout(function() {
                        if (typeof loadContent === 'function') {
                            loadContent('agenda_ajax.php');
                        } else {
                            location.reload();
                        }
                    }, 1000);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                $('#loading').addClass('hidden');
                alert('Gagal menghapus data: ' + error);
            }
        });
    }
}
</script>