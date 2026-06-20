<?php
$host = '127.0.0.1';
$port = '4306';
$dbname = 'sim_alumni_career';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=$charset", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Koneksi Database Gagal</title>';
    echo '<link rel="stylesheet" href="assets/css/bootstrap.min.css"></head><body class="bg-light">';
    echo '<div class="container py-5"><div class="alert alert-danger shadow-sm">';
    echo '<h4 class="alert-heading">Koneksi database gagal.</h4>';
    echo '<p>Pastikan MySQL XAMPP aktif, lalu import file <strong>database/alumni_career_tracker.sql</strong> ke phpMyAdmin.</p>';
    echo '<hr><small>Error: ' . htmlspecialchars($e->getMessage()) . '</small>';
    echo '</div></div></body></html>';
    exit;
}
