<?php
require_once __DIR__ . '/../config/helpers.php';
require_login();
$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'Dashboard';
$user = $_SESSION['user'] ?? ['name' => 'Admin Alumni', 'role' => 'Administrator'];

$menus = [
    ['file' => 'index.php', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
    ['file' => 'alumni.php', 'icon' => 'bi-mortarboard', 'label' => 'Data Alumni'],
    ['file' => 'companies.php', 'icon' => 'bi-building', 'label' => 'Perusahaan'],
    ['file' => 'jobs.php', 'icon' => 'bi-briefcase', 'label' => 'Lowongan Kerja'],
    ['file' => 'applications.php', 'icon' => 'bi-kanban', 'label' => 'Pelacakan Kerja'],
    ['file' => 'interactions.php', 'icon' => 'bi-chat-dots', 'label' => 'Hubungan Alumni'],
    ['file' => 'reports.php', 'icon' => 'bi-bar-chart-line', 'label' => 'Laporan'],
    ['file' => 'users.php', 'icon' => 'bi-person-gear', 'label' => 'Admin User'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Sistem Manajemen Hubungan Alumni dan Pelacakan Kerja">
  <title><?= e($pageTitle) ?> | SIM Alumni Career</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/custom-alumni.css">
</head>
<body>
  <div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
      <div class="sidebar-header">
        <a class="brand-mark" href="index.php" aria-label="SIM Alumni Career dashboard">
          <span class="brand-icon"><i class="bi bi-mortarboard-fill" aria-hidden="true"></i></span>
          <span class="brand-copy">
            <span class="brand-title">SIM Alumni</span>
            <span class="brand-subtitle">Career Tracker</span>
          </span>
        </a>
      </div>
      <nav class="sidebar-nav">
        <?php foreach ($menus as $menu): ?>
          <a class="nav-link <?= $currentPage === $menu['file'] ? 'active' : '' ?>" href="<?= e($menu['file']) ?>">
            <span class="nav-icon"><i class="bi <?= e($menu['icon']) ?>" aria-hidden="true"></i></span>
            <span class="nav-text"><?= e($menu['label']) ?></span>
          </a>
        <?php endforeach; ?>
      </nav>
      <div class="sidebar-user">
        <img class="avatar-img avatar-md sidebar-user-avatar" src="/pemweb/eas/alumni-career-tracker/alumni-career-tracker/assets/images/avatar/rosyid-1.jpg?v=999" alt="Admin">
        <strong><?= e($user['name']) ?></strong>
        <small><?= e($user['role']) ?></small>
      </div>
      <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span class="sidebar-footer-text">Database alumni aktif</span>
      </div>
    </aside>
    <div class="admin-main">
      <nav class="navbar admin-navbar navbar-expand bg-white">
        <div class="container-fluid px-3 px-lg-4">
          <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle sidebar">
            <span></span><span></span><span></span>
          </button>
          <form class="d-none d-md-flex ms-3 flex-grow-1" role="search" method="get" action="alumni.php">
            <input class="form-control search-input" name="q" type="search" placeholder="Cari alumni berdasarkan nama, NIM, prodi, atau perusahaan" aria-label="Search">
          </form>
          <div class="navbar-actions ms-auto">
            <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
              <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
            </button>
            <div class="dropdown">
              <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="avatar-img avatar-sm" src="/pemweb/eas/alumni-career-tracker/alumni-career-tracker/assets/images/avatar/rosyid-1.jpg?v=999" alt="Admin">
                <span class="profile-name d-none d-sm-inline"><?= e($user['name']) ?></span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="users.php">Kelola Admin</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="logout.php">Keluar</a></li>
              </ul>
            </div>
          </div>
        </div>
      </nav>
      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <?php if ($f = flash()): ?>
            <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
              <?= e($f['message']) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          <?php endif; ?>
