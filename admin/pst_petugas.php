<?php
// Proses CRUD Petugas
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_petugas'])) {
        $foto = '';
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/pst/foto/';
            if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $foto = 'uploads/pst/foto/petugas_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../' . $foto);
        }
        
        $data = [
            'nip' => $_POST['nip'],
            'nama' => $_POST['nama'],
            'jabatan' => $_POST['jabatan'],
            'foto' => $foto
        ];
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            if (!empty($foto)) {
                $pst->updatePetugas($_POST['id'], $data);
            } else {
                $petugas = $pst->getPetugasById($_POST['id']);
                $data['foto'] = $petugas['foto'];
                $pst->updatePetugas($_POST['id'], $data);
            }
            $message = "Petugas berhasil diupdate";
        } else {
            $pst->createPetugas($data);
            $message = "Petugas berhasil ditambahkan";
        }
    }
    
    if (isset($_POST['delete_petugas'])) {
        $pst->deletePetugas($_POST['id']);
        $message = "Petugas berhasil dihapus";
    }
    
    if (isset($_POST['generate_qr'])) {
        $petugas = $pst->getPetugasById($_POST['id']);
        $qr_data = $baseUrl . "/absensi_pst.php?nip=" . urlencode($petugas['nip']);
        $qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qr_data);
        $pst->updateQrCode($_POST['id'], $qr_code_url);
        $message = "QR Code berhasil digenerate";
    }
}

$petugasList = $pst->getAllPetugas();
?>

<div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white flex justify-between items-center">
        <h5 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-users text-blue-600 mr-2"></i>
            Data Petugas PST
        </h5>
        <button onclick="showAddPetugasForm()" class="px-3 py-1 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">
            <i class="fas fa-plus mr-1"></i>Tambah Petugas
        </button>
    </div>
    <div class="overflow-x-auto p-4">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2 text-left">Foto</th>
                    <th class="px-4 py-2 text-left">NIP</th>
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">Jabatan</th>
                    <th class="px-4 py-2 text-left">QR Code</th>
                    <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($petugasList as $p): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">
                        <?php if ($p['foto'] && file_exists('../' . $p['foto'])): ?>
                            <img src="<?php echo $baseUrl; ?>/<?php echo $p['foto']; ?>" class="w-10 h-10 rounded-full object-cover">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-user text-gray-500"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($p['nip']); ?></td>
                    <td class="px-4 py-2 font-medium"><?php echo htmlspecialchars($p['nama']); ?></td>
                    <td class="px-4 py-2"><?php echo htmlspecialchars($p['jabatan']); ?></td>
                    <td class="px-4 py-2">
                        <?php if ($p['qr_code']): ?>
                            <img src="<?php echo $p['qr_code']; ?>" class="w-12 h-12">
                        <?php else: ?>
                            <span class="text-gray-400 text-sm">Belum ada</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2 text-center">
                        <button onclick="editPetugas(<?php echo $p['id']; ?>)" class="text-yellow-600 hover:text-yellow-800 mx-1">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deletePetugas(<?php echo $p['id']; ?>, '<?php echo addslashes($p['nama']); ?>')" class="text-red-600 hover:text-red-800 mx-1">
                            <i class="fas fa-trash"></i>
                        </button>
                        <?php if (!$p['qr_code']): ?>
                            <button onclick="generateQR(<?php echo $p['id']; ?>)" class="text-blue-600 hover:text-blue-800 mx-1" title="Generate QR Code">
                                <i class="fas fa-qrcode"></i>
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form Petugas -->
<div id="petugasModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <h3 class="text-xl font-bold mb-4" id="modalTitle">Tambah Petugas</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="petugasId">
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">NIP</label>
                <input type="text" name="nip" id="nip" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Jabatan</label>
                <input type="text" name="jabatan" id="jabatan" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Foto</label>
                <input type="file" name="foto" accept="image/*" class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="flex gap-2">
                <button type="submit" name="save_petugas" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
                <button type="button" onclick="closePetugasModal()" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddPetugasForm() {
    document.getElementById('modalTitle').innerText = 'Tambah Petugas';
    document.getElementById('petugasId').value = '';
    document.getElementById('nip').value = '';
    document.getElementById('nama').value = '';
    document.getElementById('jabatan').value = '';
    document.getElementById('petugasModal').classList.remove('hidden');
}

function closePetugasModal() {
    document.getElementById('petugasModal').classList.add('hidden');
}

function editPetugas(id) {
    $.ajax({
        url: 'pst_process.php',
        type: 'POST',
        data: { get_petugas: id },
        dataType: 'json',
        success: function(data) {
            document.getElementById('modalTitle').innerText = 'Edit Petugas';
            document.getElementById('petugasId').value = data.id;
            document.getElementById('nip').value = data.nip;
            document.getElementById('nama').value = data.nama;
            document.getElementById('jabatan').value = data.jabatan;
            document.getElementById('petugasModal').classList.remove('hidden');
        }
    });
}

function deletePetugas(id, name) {
    Swal.fire({
        title: 'Hapus Petugas?',
        html: `Yakin ingin menghapus <strong>${name}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            $('<form method="POST">').append('<input type="hidden" name="delete_petugas"><input type="hidden" name="id" value="' + id + '">').appendTo('body').submit();
        }
    });
}

function generateQR(id) {
    $('<form method="POST">').append('<input type="hidden" name="generate_qr"><input type="hidden" name="id" value="' + id + '">').appendTo('body').submit();
}
</script>