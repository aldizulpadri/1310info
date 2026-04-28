<?php
// File: api/get_tamu_from_csv.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/config.php';

$csv_url = "https://docs.google.com/spreadsheets/d/1GcQ86DlHvypcLFWnKg9kRQWwROZBfUW-hGWB9RBSaM4/export?format=csv";

function getDataFromCSV($url) {
    $data = @file_get_contents($url);
    if ($data === false) {
        return ['error' => 'Gagal mengambil data dari Google Spreadsheet'];
    }
    
    $rows = array_map("str_getcsv", explode("\n", $data));
    if (empty(end($rows)[0])) {
        array_pop($rows);
    }
    
    // Hapus header (baris pertama)
    $header = array_shift($rows);
    
    $result = [];
    foreach ($rows as $row) {
        if (count($row) >= 2) {
            $result[] = [
                'nama' => trim($row[0] ?? ''),
                'keperluan' => trim($row[1] ?? 'Umum'),
                'instansi' => trim($row[2] ?? ''),
                'timestamp' => trim($row[3] ?? '')
            ];
        }
    }
    
    return $result;
}

$data = getDataFromCSV($csv_url);

if (isset($data['error'])) {
    echo json_encode(['success' => false, 'message' => $data['error']]);
} else {
    echo json_encode(['success' => true, 'data' => $data]);
}
?>