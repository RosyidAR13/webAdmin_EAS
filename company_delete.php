<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();
$id = $_GET['id'] ?? null;
if ($id) { $stmt = $pdo->prepare('DELETE FROM companies WHERE id=?'); $stmt->execute([$id]); flash('success','Data perusahaan berhasil dihapus.'); }
redirect('companies.php');
