<?php
require_once 'classes/Database.php';

// Koneksi database
$database = new Database();
$conn = $database->getConnection();

$query = mysqli_query($conn, "SELECT * FROM pst_petugas");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar QR Code Petugas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .header h1 {
            margin-bottom: 10px;
        }
        
        .btn-group {
            margin-top: 15px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin: 0 5px;
        }
        
        .btn-primary {
            background: white;
            color: #667eea;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .qr-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .qr-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .qr-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .qr-card img {
            width: 200px;
            height: 200px;
            object-fit: contain;
            margin: 10px 0;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 10px;
        }
        
        .qr-card h3 {
            margin: 15px 0 5px;
            color: #333;
            font-size: 18px;
        }
        
        .qr-card .nip {
            color: #666;
            font-size: 12px;
            font-family: monospace;
            margin: 5px 0;
        }
        
        .qr-card .jabatan {
            color: #764ba2;
            font-size: 14px;
            font-weight: 600;
            margin: 5px 0;
        }
        
        .card-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        .btn-small {
            padding: 8px 16px;
            font-size: 12px;
        }
        
        .btn-print {
            background: #17a2b8;
            color: white;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        
        .no-qr {
            width: 200px;
            height: 200px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin: 10px auto;
            color: #999;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .qr-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎫 QR Code Petugas</h1>
            <p>Scan QR Code ini untuk melakukan absensi</p>
            <div class="btn-group">
                <a href="qr_absensi.php" class="btn btn-primary">📱 Halaman Absensi</a>
                <button onclick="printAllQR()" class="btn btn-success">🖨️ Print Semua QR Code</button>
            </div>
        </div>
        
        <div class="qr-grid">
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)): 
            ?>
                <div class="qr-card" id="qr-card-<?php echo $no; ?>">
                    <?php if (!empty($row['qr_code']) && file_exists($row['qr_code'])): ?>
                        <img src="<?php echo htmlspecialchars($row['qr_code']); ?>" alt="QR Code <?php echo htmlspecialchars($row['nama']); ?>">
                    <?php else: ?>
                        <div class="no-qr">
                            ⚠️ QR Code<br>belum dibuat
                        </div>
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($row['nama']); ?></h3>
                    <div class="nip">NIP: <?php echo htmlspecialchars($row['nip']); ?></div>
                    <div class="jabatan"><?php echo htmlspecialchars($row['jabatan']); ?></div>
                    <div class="card-actions">
                        <?php if (!empty($row['qr_code']) && file_exists($row['qr_code'])): ?>
                            <button class="btn btn-small btn-print" onclick="printSingleQR('<?php echo htmlspecialchars($row['qr_code']); ?>', '<?php echo htmlspecialchars($row['nama']); ?>', '<?php echo htmlspecialchars($row['nip']); ?>', '<?php echo htmlspecialchars($row['jabatan']); ?>')">
                                🖨️ Cetak
                            </button>
                        <?php endif; ?>
                        <button class="btn btn-small btn-warning" onclick="window.location.href='generate_qrcode.php'">
                            🔄 Generate Ulang
                        </button>
                    </div>
                </div>
            <?php 
            $no++;
            endwhile; 
            ?>
        </div>
    </div>
    
    <script>
        function printSingleQR(qrPath, nama, nip, jabatan) {
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Cetak QR Code - ${nama}</title>
                    <style>
                        * { margin: 0; padding: 0; box-sizing: border-box; }
                        body {
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            height: 100vh;
                            font-family: 'Segoe UI', Arial, sans-serif;
                            background: white;
                        }
                        .qr-container {
                            text-align: center;
                            padding: 20px;
                        }
                        img {
                            width: 300px;
                            height: 300px;
                            margin: 20px;
                        }
                        h2 {
                            margin: 10px 0;
                            color: #333;
                        }
                        .nip {
                            color: #666;
                            font-family: monospace;
                            margin: 5px 0;
                        }
                        .jabatan {
                            color: #764ba2;
                            margin: 5px 0;
                        }
                        .footer {
                            margin-top: 20px;
                            font-size: 12px;
                            color: #999;
                        }
                    </style>
                </head>
                <body>
                    <div class="qr-container">
                        <img src="${qrPath}" alt="QR Code">
                        <h2>${nama}</h2>
                        <div class="nip">NIP: ${nip}</div>
                        <div class="jabatan">${jabatan}</div>
                        <div class="footer">Scan QR Code untuk absensi</div>
                    </div>
                    <script>
                        window.onload = function() {
                            window.print();
                            setTimeout(function() { window.close(); }, 500);
                        }
                    <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
        }
        
        function printAllQR() {
            const cards = document.querySelectorAll('.qr-card');
            const printWindow = window.open('', '_blank');
            
            let html = `
                <html>
                <head>
                    <title>Cetak Semua QR Code Petugas</title>
                    <style>
                        * { margin: 0; padding: 0; box-sizing: border-box; }
                        body {
                            font-family: 'Segoe UI', Arial, sans-serif;
                            padding: 20px;
                        }
                        .page {
                            page-break-after: always;
                        }
                        .qr-container {
                            text-align: center;
                            padding: 30px;
                            border: 1px solid #eee;
                            margin: 10px;
                            border-radius: 10px;
                        }
                        img {
                            width: 250px;
                            height: 250px;
                        }
                        h3 {
                            margin: 10px 0;
                        }
                        @media print {
                            .page {
                                page-break-after: always;
                            }
                        }
                    </style>
                </head>
                <body>
            `;
            
            cards.forEach((card, index) => {
                const img = card.querySelector('img');
                const nama = card.querySelector('h3')?.innerText || '';
                const nip = card.querySelector('.nip')?.innerText || '';
                const jabatan = card.querySelector('.jabatan')?.innerText || '';
                const imgSrc = img ? img.src : '';
                
                html += `
                    <div class="page">
                        <div class="qr-container">
                            ${imgSrc ? `<img src="${imgSrc}" alt="QR Code">` : '<div>QR Code tidak tersedia</div>'}
                            <h3>${nama}</h3>
                            <div>${nip}</div>
                            <div>${jabatan}</div>
                        </div>
                    </div>
                `;
            });
            
            html += `</body></html>`;
            printWindow.document.write(html);
            printWindow.document.close();
            printWindow.print();
        }
    </script>
</body>
</html>