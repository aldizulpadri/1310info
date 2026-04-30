<?php
$stats = $pst->getStatistikHariIni();
$absensi = $pst->getAbsensiHariIni();
$laporan = $pst->getLaporanHarian(date('Y-m-d'));
?>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-4 text-white">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm opacity-80">Petugas Hadir</p>
                <p class="text-3xl font-bold"><?php echo $stats['total_hadir']; ?></p>
                <p class="text-xs opacity-75">Dari <?php echo $stats['total_hadir'] + $stats['total_belum_hadir']; ?> petugas</p>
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

<!-- Absensi Hari Ini -->
<div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h3 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-clock text-blue-500 mr-2"></i>Absensi Hari Ini (<?php echo date('d/m/Y'); ?>)
        </h3>
    </div>
    <div class="overflow-x-auto p-4">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">NIP</th>
                    <th class="px-4 py-2 text-left">Jabatan</th>
                    <th class="px-4 py-2 text-left">Jam Masuk</th>
                    <th class="px-4 py-2 text-left">Jam Keluar</th>
                    <th class="px-4 py-2 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($absensi)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-gray-500">Belum ada data absensi hari ini</td></tr>
                <?php else: ?>
                    <?php foreach ($absensi as $a): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2"><?php echo htmlspecialchars($a['nama']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($a['nip']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($a['jabatan']); ?></td>
                            <td class="px-4 py-2"><?php echo $a['jam_masuk']; ?></td>
                            <td class="px-4 py-2"><?php echo $a['jam_keluar'] ?? '-'; ?></td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Hadir</span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Laporan Singkat -->
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h3 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-file-alt text-blue-500 mr-2"></i>Laporan Hari Ini
        </h3>
    </div>
    <div class="overflow-x-auto p-4">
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
                <?php if (empty($laporan)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-gray-500">Belum ada laporan hari ini</td></tr>
                <?php else: ?>
                    <?php foreach ($laporan as $l): ?>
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