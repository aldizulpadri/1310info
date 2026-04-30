<?php
if (empty($dataTamu)): ?>
    <tr>
        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
            <i class="fas fa-inbox text-3xl mb-2 block"></i>
            Belum ada data tamu
        </td>
    </tr>
<?php else: ?>
    <?php foreach ($dataTamu as $index => $tamu): ?>
    <tr class="hover:bg-gray-50 transition">
        <td class="px-4 py-3 text-sm text-gray-900"><?php echo $index + 1; ?></td>
        <td class="px-4 py-3 text-sm text-gray-900"><?php echo date('d/m/Y H:i', strtotime($tamu['created_at'])); ?></td>
        <td class="px-4 py-3 font-medium text-gray-800"><?php echo htmlspecialchars($tamu['nama']); ?></td>
        <td class="px-4 py-3 text-sm text-gray-600"><?php echo htmlspecialchars($tamu['email_address'] ?? '-'); ?></td>
        <td class="px-4 py-3 text-sm text-gray-600"><?php echo htmlspecialchars($tamu['nomor_telp'] ?? '-'); ?></td>
        <td class="px-4 py-3 text-sm text-gray-600"><?php echo htmlspecialchars($tamu['asal_instansi'] ?? '-'); ?></td>
        <td class="px-4 py-3 text-sm text-gray-600"><?php echo htmlspecialchars($tamu['tujuan_kunjungan'] ?? '-'); ?></td>
        <!-- <td class="px-4 py-3 text-center">
            <button onclick="editData(<?php echo $tamu['id']; ?>)" class="text-yellow-600 hover:text-yellow-800 mx-1" title="Edit">
                <i class="fas fa-edit"></i>
            </button>
            <button onclick="deleteData(<?php echo $tamu['id']; ?>, '<?php echo addslashes($tamu['nama']); ?>')" class="text-red-600 hover:text-red-800 mx-1" title="Hapus">
                <i class="fas fa-trash"></i>
            </button>
        </td> -->
    </tr>
    <?php endforeach; ?>
<?php endif; ?>