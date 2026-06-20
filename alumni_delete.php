<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM alumni WHERE id = ?');
    $stmt->execute([$id]);
    flash('success', 'Data alumni berhasil dihapus.');
}
redirect('alumni.php');
