<?php
// File: admin/pst_ajax.php
// Hapus session_start() karena sudah di dashboard.php
// session_start();

require_once '../classes/Database.php';
require_once '../classes/BaseModel.php';
require_once '../classes/PST.php';
require_once '../classes/Settings.php';

$database = new Database();
$db = $database->getConnection();
$pst = new PST($db);
$settingsModel = new Settings($db);
$settings = $settingsModel->getAll();
$satker = $settings['satker'] ?? 'BPS Kab Solok Selatan';
$baseUrl = $settings['base_url'] ?? 'http://localhost/1310info';

// Ambil tab dari GET atau POST
$activeTab = $_GET['tab'] ?? $_POST['tab'] ?? 'dashboard';
$message = '';
$error = '';

// ==================== PROSES FORM ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // SIMPAN PETUGAS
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
        $activeTab = 'petugas';
    }
    
    // HAPUS PETUGAS
    if (isset($_POST['delete_petugas'])) {
        $pst->deletePetugas($_POST['id']);
        $message = "Petugas berhasil dihapus";
        $activeTab = 'petugas';
    }
    
    // GENERATE QR
    if (isset($_POST['generate_qr'])) {
        $petugas = $pst->getPetugasById($_POST['id']);
        $qr_data = $baseUrl . "/absensi_pst.php?nip=" . urlencode($petugas['nip']);
        $qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qr_data);
        $pst->updateQrCode($_POST['id'], $qr_code_url);
        $message = "QR Code berhasil digenerate";
        $activeTab = 'petugas';
    }
    
    // LAPORAN HARIAN
    if (isset($_POST['save_laporan'])) {
        $data = [
            'tanggal' => $_POST['tanggal'],
            'petugas_id' => $_POST['petugas_id'],
            'jumlah_pelayanan' => $_POST['jumlah_pelayanan'],
            'jumlah_keluhan' => $_POST['jumlah_keluhan'],
            'jumlah_selesai' => $_POST['jumlah_selesai'],
            'keterangan' => $_POST['keterangan']
        ];
        $pst->saveLaporanHarian($data);
        $message = "Laporan berhasil disimpan";
        $activeTab = 'laporan';
    }
    
    // DOKUMENTASI
    if (isset($_POST['upload_dokumentasi'])) {
        $jenis = $_POST['jenis'];
        $keterangan = $_POST['keterangan'];
        $tanggal = $_POST['tanggal'];
        $file_path = '';
        
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/pst/dokumentasi/';
            if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
            $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $new_name = 'dok_' . time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['file']['tmp_name'], $upload_dir . $new_name);
            $file_path = 'uploads/pst/dokumentasi/' . $new_name;
        }
        
        if ($file_path) {
            $data = [
                'tanggal' => $tanggal,
                'petugas_id' => $_POST['petugas_id'],
                'jenis' => $jenis,
                'file_path' => $file_path,
                'keterangan' => $keterangan
            ];
            $pst->saveDokumentasi($data);
            $message = "Dokumentasi berhasil diupload";
            $activeTab = 'dokumentasi';
        }
    }
}

// HAPUS DOKUMENTASI via GET
if (isset($_GET['delete_dok'])) {
    $pst->deleteDokumentasi($_GET['delete_dok']);
    $message = "Dokumentasi berhasil dihapus";
    $activeTab = 'dokumentasi';
}

// Ambil data untuk ditampilkan
$petugasList = $pst->getAllPetugas();
$absensi = $pst->getAbsensiHariIni();
$stats = $pst->getStatistikHariIni();
$selected_date = $_GET['tanggal'] ?? date('Y-m-d');
$laporanList = $pst->getLaporanHarian($selected_date);
$dokumentasi = $pst->getDokumentasi($selected_date);
?>

<script>
function loadPSTTab(tab) {
    if (typeof parent.loadContent === 'function') {
        parent.loadContent('pst_ajax.php?tab=' + tab);
    } else {
        window.location.href = '?tab=' + tab;
    }
}
</script>

<div class="fade-in">
    <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-headset text-blue-600 mr-2"></i>
            PST - Pelayanan Statistik Terpadu
        </h1>
    </div>

    <!-- Tabs Navigation - Menggunakan loadPSTTab -->
    <div class="flex flex-wrap gap-2 mb-6">
        <button onclick="loadPSTTab('dashboard')" class="px-4 py-2 rounded-lg <?php echo $activeTab == 'dashboard' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
            <i class="fas fa-chart-line mr-2"></i>Dashboard
        </button>
        <button onclick="loadPSTTab('petugas')" class="px-4 py-2 rounded-lg <?php echo $activeTab == 'petugas' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
            <i class="fas fa-users mr-2"></i>Petugas
        </button>
        <button onclick="loadPSTTab('absensi')" class="px-4 py-2 rounded-lg <?php echo $activeTab == 'absensi' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
            <i class="fas fa-fingerprint mr-2"></i>Absensi
        </button>
        <button onclick="loadPSTTab('scan')" class="px-4 py-2 rounded-lg <?php echo $activeTab == 'scan' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
            <i class="fas fa-qrcode mr-2"></i>Scan QR
        </button>
        <button onclick="loadPSTTab('laporan')" class="px-4 py-2 rounded-lg <?php echo $activeTab == 'laporan' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
            <i class="fas fa-file-alt mr-2"></i>Laporan Harian
        </button>
        <button onclick="loadPSTTab('dokumentasi')" class="px-4 py-2 rounded-lg <?php echo $activeTab == 'dokumentasi' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
            <i class="fas fa-camera mr-2"></i>Dokumentasi
        </button>
    </div>

    <!-- Pesan Sukses/Error -->
    <?php if ($message): ?>
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- CONTENT PER TAB (sama seperti sebelumnya, hanya ganti link dengan button) -->
    <?php if ($activeTab == 'dashboard'): ?>
        <!-- Dashboard content -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm opacity-80">Petugas Hadir</p>
                        <p class="text-3xl font-bold"><?php echo $stats['total_hadir']; ?></p>
                    </div>
                    <i class="fas fa-user-check text-4xl opacity-50"></i>
                </div>
            </div>
            <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-4 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm opacity-80">Belum Hadir</p>
                        <p class="text-3xl font-bold"><?php echo $stats['total_belum_hadir']; ?></p>
                    </div>
                    <i class="fas fa-user-clock text-4xl opacity-50"></i>
                </div>
            </div>
            <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl p-4 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm opacity-80">Total Pelayanan</p>
                        <p class="text-3xl font-bold"><?php echo $stats['total_pelayanan']; ?></p>
                    </div>
                    <i class="fas fa-chart-line text-4xl opacity-50"></i>
                </div>
            </div>
            <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-4 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm opacity-80">Total Keluhan</p>
                        <p class="text-3xl font-bold"><?php echo $stats['total_keluhan']; ?></p>
                    </div>
                    <i class="fas fa-comment-dots text-4xl opacity-50"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h3 class="text-lg font-semibold">Absensi Hari Ini (<?php echo date('d/m/Y'); ?>)</h3>
            </div>
            <div class="overflow-x-auto p-4">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr><th class="px-4 py-2">Nama</th><th class="px-4 py-2">NIP</th><th class="px-4 py-2">Jabatan</th><th class="px-4 py-2">Jam Masuk</th><th class="px-4 py-2">Jam Keluar</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($absensi)): ?>
                            <tr><td colspan="5" class="text-center py-4">Belum ada data</td></tr>
                        <?php else: ?>
                            <?php foreach ($absensi as $a): ?>
                                <tr class="border-b"><td class="px-4 py-2"><?php echo htmlspecialchars($a['nama']); ?></td><td class="px-4 py-2"><?php echo htmlspecialchars($a['nip']); ?></td><td class="px-4 py-2"><?php echo htmlspecialchars($a['jabatan']); ?></td><td class="px-4 py-2"><?php echo $a['jam_masuk']; ?></td><td class="px-4 py-2"><?php echo $a['jam_keluar'] ?? '-'; ?></td></tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($activeTab == 'petugas'): ?>
        <!-- Petugas content - simplified -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b flex justify-between">
                <h3 class="text-lg font-semibold">Data Petugas PST</h3>
                <button onclick="showPetugasForm()" class="px-3 py-1 bg-green-600 text-white rounded-lg text-sm">+ Tambah</button>
            </div>
            <div class="overflow-x-auto p-4">
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr><th>NIP</th><th>Nama</th><th>Jabatan</th><th>QR</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($petugasList as $p): ?>
                        <tr class="border-b">
                            <td class="px-4 py-2"><?php echo htmlspecialchars($p['nip']); ?></td>
                            <td class="px-4 py-2 font-medium"><?php echo htmlspecialchars($p['nama']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($p['jabatan']); ?></td>
                            <td class="px-4 py-2">
                                <?php if ($p['qr_code']): ?>
                                    <img src="<?php echo $p['qr_code']; ?>" class="w-10 h-10">
                                <?php else: ?>
                                    <button onclick="generateQR(<?php echo $p['id']; ?>)" class="text-blue-600">Generate QR</button>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2">
                                <button onclick="editPetugas(<?php echo $p['id']; ?>)" class="text-yellow-600 mr-2"><i class="fas fa-edit"></i></button>
                                <button onclick="deletePetugas(<?php echo $p['id']; ?>)" class="text-red-600"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Form -->
        <div id="petugasModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg max-w-md w-full p-6">
                <h3 class="text-xl font-bold mb-4" id="modalTitle">Tambah Petugas</h3>
                <form method="POST" enctype="multipart/form-data" id="petugasForm">
                    <input type="hidden" name="id" id="petugasId">
                    <div class="mb-3"><label>NIP</label><input type="text" name="nip" id="nip" required class="w-full border rounded-lg px-3 py-2"></div>
                    <div class="mb-3"><label>Nama</label><input type="text" name="nama" id="nama" required class="w-full border rounded-lg px-3 py-2"></div>
                    <div class="mb-3"><label>Jabatan</label><input type="text" name="jabatan" id="jabatan" required class="w-full border rounded-lg px-3 py-2"></div>
                    <div class="mb-3"><label>Foto</label><input type="file" name="foto" accept="image/*" class="w-full border rounded-lg px-3 py-2"></div>
                    <div class="flex gap-2">
                        <button type="submit" name="save_petugas" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Batal</button>
                    </div>
                </form>
            </div>
        </div>

    <?php elseif ($activeTab == 'absensi'): ?>
        <!-- Absensi content -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h3 class="text-lg font-semibold">Data Absensi Hari Ini</h3>
            </div>
            <div class="overflow-x-auto p-4">
                <table class="min-w-full">
                    <thead class="bg-gray-100"><tr><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Jam Masuk</th><th>Jam Keluar</th></tr></thead>
                    <tbody>
                        <?php if (empty($absensi)): ?><tr><td colspan="5" class="text-center py-4">Belum ada data</td></tr>
                        <?php else: ?>
                            <?php foreach ($absensi as $a): ?>
                                <tr class="border-b"><td class="px-4 py-2"><?php echo htmlspecialchars($a['nama']); ?></td><td class="px-4 py-2"><?php echo htmlspecialchars($a['nip']); ?></td><td class="px-4 py-2"><?php echo htmlspecialchars($a['jabatan']); ?></td><td class="px-4 py-2"><?php echo $a['jam_masuk']; ?></td><td class="px-4 py-2"><?php echo $a['jam_keluar'] ?? '-'; ?></td></tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($activeTab == 'scan'): ?>
        <!-- Scan QR content -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h3 class="text-lg font-semibold">Scan QR Code Absensi</h3>
            </div>
            <div class="p-6 text-center">
                <div id="qr-reader" style="max-width: 400px; margin: 0 auto;"></div>
                <div class="mt-4">
                    <select id="manual_petugas" class="border rounded-lg px-3 py-2">
                        <option value="">-- Pilih Petugas --</option>
                        <?php foreach ($petugasList as $p): ?>
                            <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nama']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button onclick="absenMasuk()" class="ml-2 px-4 py-2 bg-blue-600 text-white rounded-lg">Absen Masuk</button>
                    <button onclick="absenKeluar()" class="ml-2 px-4 py-2 bg-orange-600 text-white rounded-lg">Absen Keluar</button>
                </div>
            </div>
        </div>

    <?php elseif ($activeTab == 'laporan'): ?>
        <!-- Laporan content -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h3 class="text-lg font-semibold">Laporan Harian</h3>
            </div>
            <div class="p-4">
                <div class="flex gap-4 mb-4">
                    <input type="date" id="filter_tanggal" value="<?php echo $selected_date; ?>" class="border rounded-lg px-3 py-2">
                    <button onclick="filterLaporan()" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Tampilkan</button>
                </div>
                <form method="POST" class="bg-gray-50 p-4 rounded-lg mb-4">
                    <input type="hidden" name="tanggal" value="<?php echo $selected_date; ?>">
                    <div class="grid grid-cols-2 gap-4">
                        <select name="petugas_id" class="border rounded-lg px-3 py-2"><option value="">Pilih Petugas</option><?php foreach ($petugasList as $p): ?><option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nama']); ?></option><?php endforeach; ?></select>
                        <input type="number" name="jumlah_pelayanan" placeholder="Pelayanan" class="border rounded-lg px-3 py-2">
                        <input type="number" name="jumlah_keluhan" placeholder="Keluhan" class="border rounded-lg px-3 py-2">
                        <input type="number" name="jumlah_selesai" placeholder="Selesai" class="border rounded-lg px-3 py-2">
                        <textarea name="keterangan" placeholder="Keterangan" class="col-span-2 border rounded-lg px-3 py-2" rows="2"></textarea>
                    </div>
                    <button type="submit" name="save_laporan" class="mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
                </form>
                <table class="min-w-full">
                    <thead class="bg-gray-100"><tr><th>Petugas</th><th>Pelayanan</th><th>Keluhan</th><th>Selesai</th></tr></thead>
                    <tbody>
                        <?php foreach ($laporanList as $l): ?>
                            <tr class="border-b"><td class="px-4 py-2"><?php echo htmlspecialchars($l['nama']); ?></td><td class="px-4 py-2"><?php echo $l['jumlah_pelayanan']; ?></td><td class="px-4 py-2"><?php echo $l['jumlah_keluhan']; ?></td><td class="px-4 py-2"><?php echo $l['jumlah_selesai']; ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($activeTab == 'dokumentasi'): ?>
        <!-- Dokumentasi content -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h3 class="text-lg font-semibold">Dokumentasi</h3>
            </div>
            <div class="p-4">
                <div class="flex gap-4 mb-4">
                    <input type="date" id="filter_tanggal_dok" value="<?php echo $selected_date; ?>" class="border rounded-lg px-3 py-2">
                    <button onclick="filterDokumentasi()" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Tampilkan</button>
                </div>
                <form method="POST" enctype="multipart/form-data" class="bg-gray-50 p-4 rounded-lg mb-4">
                    <input type="hidden" name="tanggal" value="<?php echo $selected_date; ?>">
                    <div class="grid grid-cols-2 gap-4">
                        <select name="petugas_id" class="border rounded-lg px-3 py-2"><option value="">Pilih Petugas</option><?php foreach ($petugasList as $p): ?><option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nama']); ?></option><?php endforeach; ?></select>
                        <select name="jenis" class="border rounded-lg px-3 py-2"><option value="foto">Foto</option><option value="video">Video</option></select>
                        <input type="file" name="file" accept="image/*,video/*" required class="col-span-2 border rounded-lg px-3 py-2">
                        <textarea name="keterangan" placeholder="Keterangan" class="col-span-2 border rounded-lg px-3 py-2" rows="2"></textarea>
                    </div>
                    <button type="submit" name="upload_dokumentasi" class="mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg">Upload</button>
                </form>
                <div class="grid grid-cols-3 gap-4">
                    <?php foreach ($dokumentasi as $dok): ?>
                        <div class="border rounded-lg overflow-hidden">
                            <?php if ($dok['jenis'] == 'foto'): ?>
                                <img src="<?php echo $baseUrl; ?>/<?php echo $dok['file_path']; ?>" class="w-full h-40 object-cover">
                            <?php else: ?>
                                <video src="<?php echo $baseUrl; ?>/<?php echo $dok['file_path']; ?>" class="w-full h-40 object-cover" controls></video>
                            <?php endif; ?>
                            <div class="p-2 text-sm">
                                <p class="font-medium"><?php echo htmlspecialchars($dok['nama']); ?></p>
                                <p class="text-gray-500 text-xs"><?php echo htmlspecialchars($dok['keterangan'] ?? ''); ?></p>
                                <a href="?tab=dokumentasi&delete_dok=<?php echo $dok['id']; ?>" class="text-red-600 text-xs" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i> Hapus</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
let html5QrCode;

function showPetugasForm() {
    document.getElementById('petugasId').value = '';
    document.getElementById('nip').value = '';
    document.getElementById('nama').value = '';
    document.getElementById('jabatan').value = '';
    document.getElementById('petugasModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('petugasModal').classList.add('hidden');
}

function editPetugas(id) {
    $.ajax({
        url: 'pst_process.php',
        type: 'POST',
        data: { get_petugas: id },
        dataType: 'json',
        success: function(data) {
            document.getElementById('petugasId').value = data.id;
            document.getElementById('nip').value = data.nip;
            document.getElementById('nama').value = data.nama;
            document.getElementById('jabatan').value = data.jabatan;
            document.getElementById('petugasModal').classList.remove('hidden');
        }
    });
}

function deletePetugas(id) {
    if(confirm('Yakin hapus petugas ini?')) {
        $('<form method="POST">').append('<input type="hidden" name="delete_petugas"><input type="hidden" name="id" value="' + id + '">').appendTo('body').submit();
    }
}

function generateQR(id) {
    if(confirm('Generate QR Code untuk petugas ini?')) {
        $('<form method="POST">').append('<input type="hidden" name="generate_qr"><input type="hidden" name="id" value="' + id + '">').appendTo('body').submit();
    }
}

function filterLaporan() {
    let tanggal = document.getElementById('filter_tanggal').value;
    loadPSTTab('laporan&tanggal=' + tanggal);
}

function filterDokumentasi() {
    let tanggal = document.getElementById('filter_tanggal_dok').value;
    loadPSTTab('dokumentasi&tanggal=' + tanggal);
}

function loadPSTTab(param) {
    if (typeof window.parent.loadContent === 'function') {
        window.parent.loadContent('pst_ajax.php?tab=' + param);
    } else {
        window.location.href = '?tab=' + param;
    }
}

function absenMasuk() {
    let id = document.getElementById('manual_petugas').value;
    if (!id) { alert('Pilih petugas'); return; }
    $('<form method="POST">').append('<input type="hidden" name="absen_masuk"><input type="hidden" name="id" value="' + id + '">').appendTo('body').submit();
}

function absenKeluar() {
    let id = document.getElementById('manual_petugas').value;
    if (!id) { alert('Pilih petugas'); return; }
    $('<form method="POST">').append('<input type="hidden" name="absen_keluar"><input type="hidden" name="id" value="' + id + '">').appendTo('body').submit();
}

function startScanner() {
    if (document.getElementById('qr-reader')) {
        html5QrCode = new Html5Qrcode("qr-reader");
        html5QrCode.start({ facingMode: "environment" }, { fps: 10, qrbox: 250 }, (decodedText) => {
            let nip = decodedText.split('nip=')[1];
            if (nip) {
                html5QrCode.stop();
                $('<form method="POST">').append('<input type="hidden" name="absen_dengan_nip"><input type="hidden" name="nip" value="' + nip + '">').appendTo('body').submit();
            }
        }).catch(err => console.log(err));
    }
}

if (window.location.href.indexOf('tab=scan') > -1) {
    setTimeout(startScanner, 500);
}
</script>