<?php
// File: config/config.php
// Hapus class Config karena sekarang menggunakan database

// =============================================
// HELPER FUNCTIONS
// =============================================

if (!function_exists('sanitizeInput')) {
    function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map('sanitizeInput', $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('formatDateTime')) {
    function formatDateTime($datetime, $format = 'd/m/Y H:i:s') {
        return date($format, strtotime($datetime));
    }
}

if (!function_exists('redirect')) {
    function redirect($url) {
        header("Location: " . $url);
        exit();
    }
}

if (!function_exists('jsonResponse')) {
    function jsonResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Hapus hardcoded CSV URL dan jumlah_data dari sini
// Data akan diambil dari database di index.php
?>