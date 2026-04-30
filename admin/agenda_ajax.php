<?php
// File: admin/agenda_ajax.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Silakan login terlebih dahulu</div>';
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Agenda.php';
require_once '../classes/Settings.php';

// Buat koneksi database
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Koneksi database gagal</div>');
}

$agenda = new Agenda($db);
$settingsModel = new Settings($db);
$settings = $settingsModel->getAll();
$satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';

$message = '';
$error = '';
$editingAgenda = null;
$showForm = false;

// Handle form submission untuk simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        // Hapus agenda via AJAX
        header('Content-Type: application/json');
        if ($agenda->delete($_POST['delete_id'])) {
            echo json_encode(['success' => true, 'message' => 'Agenda berhasil dihapus']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus agenda']);
        }
        exit();
    } elseif (isset($_POST['save'])) {
        // Simpan agenda
        $data = [
            'title' => $_POST['title'],
            'description' => $_POST['description'],
            'event_date' => $_POST['event_date'],
            'jam' => $_POST['jam'] ?? null,
            'location' => $_POST['location']
        ];
        
        if (isset($_POST['update_id']) && !empty($_POST['update_id'])) {
            // Update
            if ($agenda->update($_POST['update_id'], $data)) {
                $message = "Agenda berhasil diupdate";
            } else {
                $error = "Gagal mengupdate agenda";
            }
        } else {
            // Create
            if ($agenda->create($data)) {
                $message = "Agenda berhasil ditambahkan";
            } else {
                $error = "Gagal menambahkan agenda";
            }
        }
        $showForm = false;
    }
}

// Cek apakah ingin menampilkan form
if (isset($_GET['add']) || isset($_GET['edit'])) {
    $showForm = true;
    if (isset($_GET['edit'])) {
        $editingAgenda = $agenda->getById(intval($_GET['edit']));
    }
}

// Ambil semua data agenda
$agendas = $agenda->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Agenda - <?php echo htmlspecialchars($satker); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="fade-in">
    <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>
            Kelola Agenda
        </h1>
        <?php if (!$showForm): ?>
        <button onclick="showAddForm()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
            <i class="fas fa-plus mr-2"></i>Tambah Agenda
        </button>
        <?php endif; ?>
    </div>

    <div id="alert-message"></div>

    <?php if ($message): ?>
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg"><?php echo $message; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Form Tambah/Edit Agenda -->
    <?php if ($showForm): ?>
    <div id="form-container" class="bg-white rounded-2xl shadow-md border border-gray-100 mb-6 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-<?php echo $editingAgenda ? 'edit' : 'plus'; ?> text-blue-600 mr-2"></i>
                <?php echo $editingAgenda ? 'Edit Agenda' : 'Tambah Agenda Baru'; ?>
            </h5>
        </div>
        <div class="p-6">
            <form method="POST" id="agendaForm">
                <?php if ($editingAgenda): ?>
                    <input type="hidden" name="update_id" value="<?php echo $editingAgenda['id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Agenda *</label>
                        <input type="text" name="title" required
                               value="<?php echo $editingAgenda ? htmlspecialchars($editingAgenda['title']) : ''; ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="Masukkan judul agenda">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi *</label>
                        <textarea name="description" rows="3" required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                  placeholder="Deskripsi agenda"><?php echo $editingAgenda ? htmlspecialchars($editingAgenda['description']) : ''; ?></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Event *</label>
                        <input type="date" name="event_date" required
                               value="<?php echo $editingAgenda ? $editingAgenda['event_date'] : date('Y-m-d'); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Agenda</label>
                        <input type="time" name="jam"
                               value="<?php echo $editingAgenda && $editingAgenda['jam'] ? date('H:i', strtotime($editingAgenda['jam'])) : ''; ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Opsional, kosongkan jika tidak ada jam tertentu</p>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi *</label>
                        <input type="text" name="location" required
                               value="<?php echo $editingAgenda ? htmlspecialchars($editingAgenda['location']) : ''; ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="Tempat / lokasi acara">
                    </div>
                </div>
                
                <div class="flex gap-3 mt-4">
                    <button type="submit" name="save" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                    <button type="button" onclick="cancelForm()" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Daftar Agenda -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-list text-blue-600 mr-2"></i>
                Daftar Agenda
            </h5>
            <p class="text-sm text-gray-500 mt-1">Total: <?php echo count($agendas); ?> agenda</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($agendas)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-3xl mb-2 block"></i>
                                Belum ada agenda
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($agendas as $index => $item): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-sm text-gray-900"><?php echo $index + 1; ?></td>
                                <td class="px-4 py-3 font-medium text-gray-800"><?php echo htmlspecialchars($item['title']); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-600"><?php echo date('d/m/Y', strtotime($item['event_date'])); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-600"><?php echo $item['jam'] ? date('H:i', strtotime($item['jam'])) : '-'; ?></td>
                                <td class="px-4 py-3 text-sm text-gray-600"><?php echo htmlspecialchars($item['location']); ?></td>
                                <td class="px-4 py-3 text-center">
                                    <button onclick="editAgenda(<?php echo $item['id']; ?>)" 
                                            class="text-yellow-600 hover:text-yellow-800 mx-1 transition" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="deleteAgenda(<?php echo $item['id']; ?>, '<?php echo addslashes($item['title']); ?>')" 
                                            class="text-red-600 hover:text-red-800 mx-1 transition" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            <tr>
        </div>
    </div>
</div>

<script>
function showAddForm() {
    // Gunakan loadContent untuk menampilkan form tanpa pindah halaman
    if (typeof loadContent === 'function') {
        loadContent('agenda_ajax.php?add=1');
    } else {
        window.location.href = '?page=agenda&add=1';
    }
}

function cancelForm() {
    // Kembali ke daftar agenda
    if (typeof loadContent === 'function') {
        loadContent('agenda_ajax.php');
    } else {
        window.location.href = '?page=agenda';
    }
}

function editAgenda(id) {
    if (typeof loadContent === 'function') {
        loadContent('agenda_ajax.php?edit=' + id);
    } else {
        window.location.href = '?page=agenda&edit=' + id;
    }
}

function deleteAgenda(id, title) {
    Swal.fire({
        title: 'Hapus Agenda?',
        html: `Yakin ingin menghapus agenda <strong>${title}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'agenda_process.php',
                type: 'POST',
                data: { delete_id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Berhasil!', response.message, 'success');
                        // Refresh halaman agenda
                        if (typeof loadContent === 'function') {
                            loadContent('agenda_ajax.php');
                        } else {
                            location.reload();
                        }
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Terjadi kesalahan', 'error');
                }
            });
        }
    });
}

// Submit form dengan AJAX
$(document).ready(function() {
    $('#agendaForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: window.location.pathname,
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                // Refresh halaman agenda
                if (typeof loadContent === 'function') {
                    loadContent('agenda_ajax.php');
                } else {
                    location.reload();
                }
            },
            error: function() {
                Swal.fire('Error!', 'Terjadi kesalahan', 'error');
            }
        });
    });
});
</script>
</body>
</html>