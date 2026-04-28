<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    die('Access denied');
}

$error_log = ini_get('error_log');
echo "<h3>Error Log Location: $error_log</h3>";

if (file_exists($error_log)) {
    echo "<h3>Last 20 lines of error log:</h3>";
    echo "<pre>";
    system("tail -20 " . escapeshellarg($error_log));
    echo "</pre>";
} else {
    echo "<p>Error log file not found. Please check PHP configuration.</p>";
}
?>