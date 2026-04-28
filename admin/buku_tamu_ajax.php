<?php
// File: admin/buku_tamu_ajax.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Silakan login terlebih dahulu</div>';
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/BukuTamu.php';
require_once '../classes/Settings.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Koneksi database gagal</div>');
}

$bukuTamu = new BukuTamu($db);
$settingsModel = new Settings($db);
$settings = $settingsModel->getAll();
$satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';

$message = '';
$error = '';
$editingData = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        // Hapus data
        if ($bukuTamu->delete($_POST['delete_id'])) {
            $message = "Data berhasil dihapus";
        } else {
            $error = "Gagal menghapus data";
        }
    } elseif (isset($_POST['update_id']) && !empty($_POST['update_id'])) {
        // Update data
        $data = [
            'timestamp' => $_POST['timestamp'],
            'email_address' => $_POST['email_address'] ?? '',
            'nama' => $_POST['nama'],
            'alamat' => $_POST['alamat'] ?? '',
            'pekerjaan' => $_POST['pekerjaan'] ?? '',
            'asal_instansi' => $_POST['asal_instansi'] ?? '',
            'tujuan_kunjungan' => $_POST['tujuan_kunjungan'] ?? '',
            'nomor_telp' => $_POST['nomor_telp'] ?? ''
        ];
        
        if ($bukuTamu->update($_POST['update_id'], $data)) {
            $message = "Data berhasil diupdate";
        } else {
            $error = "Gagal mengupdate data";
        }
    } elseif (isset($_POST['save'])) {
        // Tambah data baru
        $data = [
            'timestamp' => $_POST['timestamp'],
            'email_address' => $_POST['email_address'] ?? '',
            'nama' => $_POST['nama'],
            'alamat' => $_POST['alamat'] ?? '',
            'pekerjaan' => $_POST['pekerjaan'] ?? '',
            'asal_instansi' => $_POST['asal_instansi'] ?? '',
            'tujuan_kunjungan' => $_POST['tujuan_kunjungan'] ?? '',
            'nomor_telp' => $_POST['nomor_telp'] ?? ''
        ];
        
        if ($bukuTamu->create($data)) {
            $message = "Data berhasil ditambahkan";
        } else {
            $error = "Gagal menambahkan data";
        }
    }
}

// Ambil data untuk diedit
if (isset($_GET['edit'])) {
    $editingData = $bukuTamu->getById(intval($_GET['edit']));
}

// Ambil semua data
$dataTamu = $bukuTamu->getAll();
$stats = $bukuTamu->getStatsByMonth();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - <?php echo htmlspecialchars($satker); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="fade-in">
    <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-book-open text-blue-600 mr-2"></i>
            Buku Tamu
        </h1>
        <button onclick="showAddForm()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
            <i class="fas fa-plus mr-2"></i>Tambah Tamu
        </button>
    </div>

    <div id="alert-message"></div>

    <?php if ($message): ?>
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg"><?php echo $message; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Statistik -->
    <div class="bg-white rounded-xl shadow-md p-4 mb-6">
        <h3 class="font-semibold text-gray-800 mb-3"><i class="fas fa-chart-bar text-blue-500 mr-2"></i>Statistik Kunjungan</h3>
        <div class="flex flex-wrap gap-3">
            <div class="bg-blue-50 px-4 py-2 rounded-lg">
                <span class="text-2xl font-bold text-blue-600"><?php echo count($dataTamu); ?></span>
                <span class="text-gray-600 ml-2">Total Tamu</span>
            </div>
            <?php foreach(array_slice($stats, 0, 6) as $s): ?>
                <div class="bg-gray-50 px-3 py-2 rounded-lg">
                    <span class="font-semibold"><?php echo $s['bulan']; ?></span>
                    <span class="text-blue-600 ml-2"><?php echo $s['total']; ?> tamu</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Form Tambah/Edit -->
    <div id="form-container" class="bg-white rounded-2xl shadow-md border border-gray-100 mb-6 overflow-hidden <?php echo $editingData ? '' : 'hidden'; ?>">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-<?php echo $editingData ? 'edit' : 'plus'; ?> text-blue-600 mr-2"></i>
                <?php echo $editingData ? 'Edit Data Tamu' : 'Tambah Data Tamu'; ?>
            </h5>
        </div>
        <div class="p-6">
            <form method="POST" id="bukuTamuForm">
                <?php if ($editingData): ?>
                    <input type="hidden" name="update_id" value="<?php echo $editingData['id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kunjungan *</label>
                        <input type="datetime-local" name="timestamp" 
                               value="<?php echo $editingData ? date('Y-m-d\TH:i', strtotime($editingData['timestamp'])) : date('Y-m-d\TH:i'); ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="nama" value="<?php echo $editingData ? htmlspecialchars($editingData['nama']) : ''; ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email_address" value="<?php echo $editingData ? htmlspecialchars($editingData['email_address']) : ''; ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                        <input type="text" name="nomor_telp" value="<?php echo $editingData ? htmlspecialchars($editingData['nomor_telp']) : ''; ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan</label>
                        <input type="text" name="pekerjaan" value="<?php echo $editingData ? htmlspecialchars($editingData['pekerjaan']) : ''; ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Asal Instansi</label>
                        <input type="text" name="asal_instansi" value="<?php echo $editingData ? htmlspecialchars($editingData['asal_instansi']) : ''; ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tujuan Kunjungan</label>
                        <select name="tujuan_kunjungan" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Pilih Tujuan</option>
                            <option value="Pelayanan Statistik" <?php echo ($editingData && $editingData['tujuan_kunjungan'] == 'Pelayanan Statistik') ? 'selected' : ''; ?>>Pelayanan Statistik</option>
                            <option value="Konsultasi Data" <?php echo ($editingData && $editingData['tujuan_kunjungan'] == 'Konsultasi Data') ? 'selected' : ''; ?>>Konsultasi Data</option>
                            <option value="Permohonan Data" <?php echo ($editingData && $editingData['tujuan_kunjungan'] == 'Permohonan Data') ? 'selected' : ''; ?>>Permohonan Data</option>
                            <option value="Pengaduan" <?php echo ($editingData && $editingData['tujuan_kunjungan'] == 'Pengaduan') ? 'selected' : ''; ?>>Pengaduan</option>
                            <option value="Lainnya" <?php echo ($editingData && $editingData['tujuan_kunjungan'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea name="alamat" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg"><?php echo $editingData ? htmlspecialchars($editingData['alamat']) : ''; ?></textarea>
                    </div>
                </div>
                
                <div class="flex gap-3 mt-4">
                    <button type="submit" name="save" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                    <button type="button" onclick="cancelForm()" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Tamu -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-list text-blue-600 mr-2"></i>
                Daftar Tamu
            </h5>
            <div class="flex gap-2 mt-2">
                <input type="text" id="search-input" placeholder="Cari nama, instansi, email..." 
                       class="px-3 py-1 border border-gray-300 rounded-lg text-sm w-64">
                <button onclick="searchData()" class="px-3 py-1 bg-gray-500 text-white rounded-lg text-sm hover:bg-gray-600">
                    <i class="fas fa-search"></i> Cari
                </button>
                <button onclick="refreshData()" class="px-3 py-1 bg-green-500 text-white rounded-lg text-sm hover:bg-green-600">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Telp</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Instansi</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tujuan</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody id="table-body" class="bg-white divide-y divide-gray-200">
                    <?php include 'buku_tamu_table.php'; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function refreshData() {
    if (typeof loadContent === 'function') {
        loadContent('buku_tamu_ajax.php');
    } else {
        location.reload();
    }
}

function showAddForm() {
    window.location.href = '?page=buku_tamu&add=1';
}

function cancelForm() {
    window.location.href = '?page=buku_tamu';
}

function editData(id) {
    window.location.href = '?page=buku_tamu&edit=' + id;
}

function deleteData(id, name) {
    Swal.fire({
        title: 'Hapus Data?',
        html: `Yakin ingin menghapus data <strong>${name}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'buku_tamu_process.php',
                type: 'POST',
                data: { delete_id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Berhasil!', response.message, 'success');
                        refreshData();
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                }
            });
        }
    });
}

function searchData() {
    const keyword = $('#search-input').val();
    $.ajax({
        url: 'buku_tamu_process.php',
        type: 'POST',
        data: { search: keyword },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                let html = '';
                response.data.forEach((item, index) => {
                    html += `
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">${index + 1}</td>
                            <td class="px-4 py-3 text-sm">${new Date(item.created_at).toLocaleDateString('id-ID')}</td>
                            <td class="px-4 py-3 font-medium">${escapeHtml(item.nama)}</td>
                            <td class="px-4 py-3 text-sm">${escapeHtml(item.email_address || '-')}</td>
                            <td class="px-4 py-3 text-sm">${escapeHtml(item.nomor_telp || '-')}</td>
                            <td class="px-4 py-3 text-sm">${escapeHtml(item.asal_instansi || '-')}</td>
                            <td class="px-4 py-3 text-sm">${escapeHtml(item.tujuan_kunjungan || '-')}</td>
                            <td class="px-4 py-3 text-center">
                                <button onclick="editData(${item.id})" class="text-yellow-600 hover:text-yellow-800 mx-1"><i class="fas fa-edit"></i></button>
                                <button onclick="deleteData(${item.id}, '${escapeHtml(item.nama)}')" class="text-red-600 hover:text-red-800 mx-1"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    `;
                });
                $('#table-body').html(html);
            }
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
</script>
</body>
</html>