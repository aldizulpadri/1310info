<?php
$today = date('Y-m-d');
$selected_date = $_GET['tanggal'] ?? $today;
$laporanList = $pst->getLaporanHarian($selected_date);
$petugasList = $pst->getAllPetugas();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_laporan'])) {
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
}
?>

<div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
        <h5 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-file-alt text-blue-600 mr-2"></i>
            Laporan Harian PST
        </h5>
    </div>
    <div class="p-6">
        <div class="flex gap-4 mb-6">
            <input type="date" id="filter_tanggal" value="<?php echo $selected_date; ?>" class="px-3 py-2 border rounded-lg">
            <button onclick="filterLaporan()" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Tampilkan</button>
        </div>
        
        <?php if ($message): ?>
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <!-- Form Laporan -->
        <div class="bg-gray-50 rounded-xl p-4 mb-6">
            <h4 class="font-semibold mb-3">Tambah Laporan</h4>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="hidden" name="tanggal" value="<?php echo $selected_date; ?>">
                <div>
                    <label class="block text-sm mb-1">Petugas</label>
                    <select name="petugas_id" required class="w-full px-3 py-2 border rounded-lg">
                        <option value="">Pilih Petugas</option>
                        <?php foreach ($petugasList as $p): ?>
                            <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nama']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm mb-1">Jumlah Pelayanan</label>
                    <input type="number" name="jumlah_pelayanan" value="0" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm mb-1">Jumlah Keluhan</label>
                    <input type="number" name="jumlah_keluhan" value="0" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm mb-1">Jumlah Selesai</label>
                    <input type="number" name="jumlah_selesai" value="0" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm mb-1">Keterangan</label>
                    <textarea name="keterangan" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
                </div>
                <div class="md:col-span-2">
                    <button type="submit" name="save_laporan" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan Laporan</button>
                </div>
            </form>
        </div>
        
        <!-- Tabel Laporan -->
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-left">Petugas</th>
                        <th class="px-4 py-2 text-left">Pelayanan</th>
                        <th class="px-4 py-2 text-left">Keluhan</th>
                        <th class="px-4 py-2 text-left">Selesai</th>
                        <th class="px-4 py-2 text-left">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporanList)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-gray-500">Belum ada laporan</td></tr>
                    <?php else: ?>
                        <?php foreach ($laporanList as $l): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2"><?php echo htmlspecialchars($l['nama']); ?></td>
                                <td class="px-4 py-2"><?php echo $l['jumlah_pelayanan']; ?></td>
                                <td class="px-4 py-2"><?php echo $l['jumlah_keluhan']; ?></td>
                                <td class="px-4 py-2"><?php echo $l['jumlah_selesai']; ?></td>
                                <td class="px-4 py-2"><?php echo htmlspecialchars($l['keterangan'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterLaporan() {
    let tanggal = $('#filter_tanggal').val();
    window.location.href = '?tab=laporan&tanggal=' + tanggal;
}
</script>