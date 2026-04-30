<div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
        <h5 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-qrcode text-blue-600 mr-2"></i>
            Scan QR Code Absensi
        </h5>
        <p class="text-sm text-gray-500">Arahkan kamera ke QR Code petugas untuk melakukan absen</p>
    </div>
    <div class="p-6">
        <div id="qr-reader" class="qr-scanner" style="width: 100%; max-width: 500px; margin: 0 auto;"></div>
        <div id="qr-result" class="mt-4 text-center"></div>
        
        <div class="mt-6 text-center">
            <p class="text-gray-500 text-sm">Atau pilih petugas langsung:</p>
            <select id="manual_petugas" class="mt-2 px-4 py-2 border rounded-lg">
                <option value="">-- Pilih Petugas --</option>
                <?php foreach ($pst->getAllPetugas() as $p): ?>
                    <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nama']); ?> (<?php echo $p['nip']; ?>)</option>
                <?php endforeach; ?>
            </select>
            <button onclick="absenManual()" class="ml-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Absen Masuk
            </button>
            <button onclick="absenKeluarManual()" class="ml-2 px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">
                Absen Keluar
            </button>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
let html5QrCode;

function startScanner() {
    html5QrCode = new Html5Qrcode("qr-reader");
    const qrCodeSuccessCallback = (decodedText, decodedResult) => {
        // Parse URL untuk mendapatkan NIP
        let nip = decodedText.split('nip=')[1];
        if (nip) {
            html5QrCode.stop();
            processAbsen(nip);
        }
    };
    
    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 250, height: 250 } },
        qrCodeSuccessCallback
    ).catch(err => {
        console.error("Unable to start scanning.", err);
    });
}

function processAbsen(nip) {
    $.ajax({
        url: 'pst_process.php',
        type: 'POST',
        data: { absen_dengan_nip: nip },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire('Berhasil!', response.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                Swal.fire('Gagal!', response.message, 'error');
            }
        }
    });
}

function absenManual() {
    let id = $('#manual_petugas').val();
    if (!id) {
        Swal.fire('Peringatan', 'Pilih petugas terlebih dahulu', 'warning');
        return;
    }
    $.ajax({
        url: 'pst_process.php',
        type: 'POST',
        data: { absen_masuk: id },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire('Berhasil!', response.message, 'success');
            } else {
                Swal.fire('Gagal!', response.message, 'error');
            }
        }
    });
}

function absenKeluarManual() {
    let id = $('#manual_petugas').val();
    if (!id) {
        Swal.fire('Peringatan', 'Pilih petugas terlebih dahulu', 'warning');
        return;
    }
    $.ajax({
        url: 'pst_process.php',
        type: 'POST',
        data: { absen_keluar: id },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire('Berhasil!', response.message, 'success');
            } else {
                Swal.fire('Gagal!', response.message, 'error');
            }
        }
    });
}

startScanner();
</script>