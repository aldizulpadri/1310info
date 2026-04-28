<?php
// File: admin/admin_ajax.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Silakan login terlebih dahulu</div>';
    exit();
}

// Cek role, hanya super_admin yang bisa mengelola admin
if ($_SESSION['admin_role'] !== 'super_admin') {
    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Anda tidak memiliki akses ke halaman ini</div>';
    exit();
}

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/Admin.php';
require_once '../classes/Settings.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die("Koneksi database gagal");
}

$adminModel = new Admin($db);
$settingsModel = new Settings($db);
$settings = $settingsModel->getAll();
$satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';

$admins = $adminModel->getAll();
$editingAdmin = null;

if (isset($_GET['edit'])) {
    $editingAdmin = $adminModel->getById(intval($_GET['edit']));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Admin - <?php echo $satker; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<div class="fade-in">
    <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-users-cog text-blue-600 mr-2"></i>
            Kelola Admin
        </h1>
        <div class="text-sm text-gray-500">
            <i class="fas fa-shield-alt mr-1"></i>
            Role: <?php echo ucfirst($_SESSION['admin_role'] ?? 'admin'); ?>
        </div>
    </div>

    <div id="alert-message"></div>

    <!-- Form Admin -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 mb-6 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-user-plus text-blue-600 mr-2"></i>
                <?php echo $editingAdmin ? 'Edit Admin' : 'Tambah Admin Baru'; ?>
            </h5>
        </div>
        <div class="p-6">
            <form id="admin-form" method="POST">
                <?php if ($editingAdmin): ?>
                    <input type="hidden" name="id" value="<?php echo $editingAdmin['id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user text-gray-400 mr-1"></i>
                            Nama Lengkap *
                        </label>
                        <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               id="full_name" name="full_name" 
                               value="<?php echo $editingAdmin ? htmlspecialchars($editingAdmin['full_name']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user-tag text-gray-400 mr-1"></i>
                            Username *
                        </label>
                        <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               id="username" name="username" 
                               value="<?php echo $editingAdmin ? htmlspecialchars($editingAdmin['username']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope text-gray-400 mr-1"></i>
                            Email
                        </label>
                        <input type="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               id="email" name="email" 
                               value="<?php echo $editingAdmin ? htmlspecialchars($editingAdmin['email']) : ''; ?>">
                    </div>
                    
                    <div class="mb-4">
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tag text-gray-400 mr-1"></i>
                            Role *
                        </label>
                        <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                id="role" name="role" required>
                            <option value="admin" <?php echo ($editingAdmin && $editingAdmin['role'] == 'admin') ? 'selected' : ''; ?>>
                                Admin
                            </option>
                            <option value="super_admin" <?php echo ($editingAdmin && $editingAdmin['role'] == 'super_admin') ? 'selected' : ''; ?>>
                                Super Admin
                            </option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Super Admin memiliki akses penuh termasuk mengelola admin</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-key text-gray-400 mr-1"></i>
                            Password <?php echo $editingAdmin ? '(Kosongkan jika tidak diubah)' : '*'; ?>
                        </label>
                        <input type="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               id="password" name="password" 
                               <?php echo $editingAdmin ? '' : 'required'; ?>>
                        <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-check-circle text-gray-400 mr-1"></i>
                            Konfirmasi Password
                        </label>
                        <input type="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               id="confirm_password" name="confirm_password">
                    </div>
                    
                    <div class="mb-4">
                        <label for="is_active" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-power-off text-gray-400 mr-1"></i>
                            Status
                        </label>
                        <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                id="is_active" name="is_active">
                            <option value="1" <?php echo ($editingAdmin && $editingAdmin['is_active'] == 1) ? 'selected' : ''; ?>>Aktif</option>
                            <option value="0" <?php echo ($editingAdmin && $editingAdmin['is_active'] == 0) ? 'selected' : ''; ?>>Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex gap-3 mt-4">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        <?php echo $editingAdmin ? 'Update Admin' : 'Tambah Admin'; ?>
                    </button>
                    
                    <?php if ($editingAdmin): ?>
                        <button type="button" onclick="loadContent('admin_ajax.php')" 
                                class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            <i class="fas fa-times mr-2"></i>Batal
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Admin -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
            <h5 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-list text-blue-600 mr-2"></i>
                Daftar Admin
            </h5>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terakhir Login</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($admins)): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-500">Belum ada admin</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($admins as $index => $admin): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $index + 1; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                            <i class="fas fa-user text-blue-600 text-sm"></i>
                                        </div>
                                        <?php echo htmlspecialchars($admin['full_name'] ?? '-'); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($admin['username']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($admin['email'] ?? '-'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($admin['role'] == 'super_admin'): ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                            <i class="fas fa-crown mr-1"></i> Super Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                            <i class="fas fa-user-shield mr-1"></i> Admin
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($admin['is_active'] == 1): ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i> Nonaktif
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo $admin['last_login'] ? date('d/m/Y H:i', strtotime($admin['last_login'])) : '-'; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="loadContent('admin_ajax.php?edit=<?php echo $admin['id']; ?>')" 
                                            class="text-yellow-600 hover:text-yellow-900 mr-3">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <?php if ($admin['username'] !== $_SESSION['admin_username']): ?>
                                        <button onclick="deleteAdmin(<?php echo $admin['id']; ?>)" 
                                                class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    <?php else: ?>
                                        <span class="text-gray-400 cursor-not-allowed" title="Tidak bisa menghapus akun sendiri">
                                            <i class="fas fa-trash"></i> Hapus
                                        </span>
                                    <?php endif; ?>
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
$(document).ready(function() {
    $('#admin-form').off('submit').on('submit', function(e) {
        e.preventDefault();
        
        // Validasi password
        var password = $('#password').val();
        var confirmPassword = $('#confirm_password').val();
        
        if (password !== confirmPassword) {
            $('#alert-message').html(`
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i> Password dan konfirmasi password tidak sama!
                </div>
            `);
            return false;
        }
        
        if (password.length > 0 && password.length < 6) {
            $('#alert-message').html(`
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i> Password minimal 6 karakter!
                </div>
            `);
            return false;
        }
        
        if ($('#loading').length) $('#loading').removeClass('hidden');
        
        $.ajax({
            url: 'admin_process.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            timeout: 30000,
            success: function(response) {
                if ($('#loading').length) $('#loading').addClass('hidden');
                
                if (response.success) {
                    $('#alert-message').html(`
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                    
                    setTimeout(function() {
                        if (typeof loadContent === 'function') {
                            loadContent('admin_ajax.php');
                        } else {
                            location.reload();
                        }
                    }, 1500);
                } else {
                    $('#alert-message').html(`
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-exclamation-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                }
            },
            error: function(xhr, status, error) {
                if ($('#loading').length) $('#loading').addClass('hidden');
                $('#alert-message').html(`
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i> Error: ${error}
                    </div>
                `);
            }
        });
    });
});

function deleteAdmin(id) {
    if (confirm('Yakin ingin menghapus admin ini?')) {
        if ($('#loading').length) $('#loading').removeClass('hidden');
        
        $.ajax({
            url: 'admin_process.php',
            type: 'POST',
            data: {delete_id: id},
            dataType: 'json',
            timeout: 30000,
            success: function(response) {
                if ($('#loading').length) $('#loading').addClass('hidden');
                
                if (response.success) {
                    $('#alert-message').html(`
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <i class="fas fa-check-circle mr-2"></i> ${response.message}
                        </div>
                    `);
                    
                    setTimeout(function() {
                        if (typeof loadContent === 'function') {
                            loadContent('admin_ajax.php');
                        } else {
                            location.reload();
                        }
                    }, 1000);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                if ($('#loading').length) $('#loading').addClass('hidden');
                alert('Gagal menghapus data: ' + error);
            }
        });
    }
}
</script>
</body>
</html>