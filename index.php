<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();

$pageTitle = 'Dashboard';

$totalAlumni = (int)$pdo->query('SELECT COUNT(*) FROM alumni')->fetchColumn();
$totalBekerja = (int)$pdo->query("SELECT COUNT(*) FROM alumni WHERE status_kerja = 'Bekerja'")->fetchColumn();
$totalMencari = (int)$pdo->query("SELECT COUNT(*) FROM alumni WHERE status_kerja = 'Mencari Kerja'")->fetchColumn();
$totalJobsOpen = (int)$pdo->query("SELECT COUNT(*) FROM job_vacancies WHERE status = 'Open'")->fetchColumn();
$totalCompanies = (int)$pdo->query('SELECT COUNT(*) FROM companies')->fetchColumn();
$totalApplications = (int)$pdo->query('SELECT COUNT(*) FROM job_applications')->fetchColumn();
$employmentRate = $totalAlumni > 0 ? round(($totalBekerja / $totalAlumni) * 100) : 0;

$statusRows = $pdo->query("SELECT status_kerja, COUNT(*) total FROM alumni GROUP BY status_kerja ORDER BY total DESC")->fetchAll();
$recentApplications = $pdo->query("SELECT ja.*, a.nama, a.program_studi, j.title, c.nama_perusahaan
    FROM job_applications ja
    JOIN alumni a ON a.id = ja.alumni_id
    LEFT JOIN job_vacancies j ON j.id = ja.job_id
    LEFT JOIN companies c ON c.id = COALESCE(ja.company_id, j.company_id)
    ORDER BY ja.created_at DESC LIMIT 6")->fetchAll();
$recentInteractions = $pdo->query("SELECT i.*, a.nama FROM interactions i JOIN alumni a ON a.id = i.alumni_id ORDER BY i.interaction_date DESC LIMIT 5")->fetchAll();
$maxStatus = max(array_column($statusRows ?: [['total' => 1]], 'total'));

include __DIR__ . '/partials/header.php';
?>
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
    <div>
      <p class="eyebrow mb-1">Overview</p>
      <h1 class="h3 mb-1">Dashboard Alumni Career</h1>
      <p class="text-muted mb-0">Pantau data alumni, hubungan alumni, lowongan kerja, dan status penempatan kerja dalam satu sistem.</p>
    </div>
  </div>
  <div class="heading-actions">
    <a class="btn btn-outline-secondary btn-sm" href="reports.php"><i class="bi bi-file-earmark-bar-graph"></i> Lihat Laporan</a>
    <a class="btn btn-primary btn-sm" href="alumni_form.php"><i class="bi bi-person-plus"></i> Tambah Alumni</a>
  </div>
</div>

<section class="row g-3 mt-1" aria-label="Dashboard metrics">
  <div class="col-12 col-sm-6 col-xl-3">
    <a class="stat-card-link" href="alumni.php"><article class="metric-card metric-primary"><div class="metric-top"><span class="metric-label">Total Alumni</span><span class="metric-icon"><i class="bi bi-mortarboard"></i></span></div><div class="metric-value"><?= e($totalAlumni) ?></div><div class="metric-meta"><span class="text-success"><?= e($employmentRate) ?>%</span><span>telah bekerja</span></div></article></a>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <a class="stat-card-link" href="alumni.php?status=Bekerja"><article class="metric-card metric-success"><div class="metric-top"><span class="metric-label">Alumni Bekerja</span><span class="metric-icon"><i class="bi bi-check2-circle"></i></span></div><div class="metric-value"><?= e($totalBekerja) ?></div><div class="metric-meta"><span class="text-success">Aktif</span><span>terdata pekerjaan</span></div></article></a>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <a class="stat-card-link" href="alumni.php?status=Mencari Kerja"><article class="metric-card metric-warning"><div class="metric-top"><span class="metric-label">Mencari Kerja</span><span class="metric-icon"><i class="bi bi-search"></i></span></div><div class="metric-value"><?= e($totalMencari) ?></div><div class="metric-meta"><span class="text-warning">Perlu follow up</span><span>konseling karier</span></div></article></a>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <a class="stat-card-link" href="jobs.php?status=Open"><article class="metric-card metric-danger"><div class="metric-top"><span class="metric-label">Lowongan Open</span><span class="metric-icon"><i class="bi bi-briefcase"></i></span></div><div class="metric-value"><?= e($totalJobsOpen) ?></div><div class="metric-meta"><span class="text-primary"><?= e($totalCompanies) ?> mitra</span><span>perusahaan</span></div></article></a>
  </div>
</section>

<section class="row g-3 mt-1">
  <div class="col-12 col-xl-8">
    <div class="panel h-100">
      <div class="panel-header">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-graph-up-arrow"></i><span>Status Kerja Alumni</span></h2>
          <p class="text-muted mb-0">Distribusi status kerja alumni berdasarkan data terbaru.</p>
        </div>
      </div>
      <div class="chart-bars" aria-label="Grafik status kerja alumni">
        <?php foreach ($statusRows as $row): $height = max(14, round(($row['total'] / $maxStatus) * 95)); ?>
          <div class="chart-column" style="height: 210px;"><span style="height: <?= e($height) ?>%;"></span><small><?= e($row['status_kerja']) ?><br><strong><?= e($row['total']) ?></strong></small></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="col-12 col-xl-4">
    <div class="panel h-100">
      <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-activity"></i><span>Aktivitas Alumni</span></h2><p class="text-muted mb-0">Riwayat hubungan alumni terbaru.</p></div></div>
      <div class="activity-list">
        <?php foreach ($recentInteractions as $item): ?>
          <div class="activity-item"><span class="activity-dot bg-primary"></span><div><p class="mb-1 fw-semibold"><?= e($item['subject']) ?></p><p class="text-muted small mb-0"><?= e($item['nama']) ?> • <?= e($item['interaction_type']) ?> • <?= e(date_id($item['interaction_date'])) ?></p></div></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="panel mt-3">
  <div class="panel-header">
    <div>
      <h2 class="h5 mb-1 section-title"><i class="bi bi-kanban"></i><span>Pelacakan Lamaran Terbaru</span></h2>
      <p class="text-muted mb-0">Status lamaran dan penempatan kerja alumni.</p>
    </div>
    <a class="btn btn-outline-secondary btn-sm" href="applications.php">Kelola Pelacakan</a>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Alumni</th><th>Lowongan/Perusahaan</th><th>Tanggal Lamar</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($recentApplications as $app): ?>
        <tr>
          <td><div class="fw-semibold"><?= e($app['nama']) ?></div><div class="small-muted"><?= e($app['program_studi']) ?></div></td>
          <td><div><?= e($app['title'] ?? 'Lamaran langsung') ?></div><div class="small-muted"><?= e($app['nama_perusahaan'] ?? '-') ?></div></td>
          <td><?= e(date_id($app['applied_date'])) ?></td>
          <td><span class="badge <?= e(badge_class($app['status'])) ?>"><?= e($app['status']) ?></span></td>
          <td class="text-end"><a class="btn btn-light btn-sm" href="application_form.php?id=<?= e($app['id']) ?>">Detail</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
