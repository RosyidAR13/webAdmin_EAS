<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();
$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare('SELECT * FROM alumni WHERE id = ?');
$stmt->execute([$id]);
$alumni = $stmt->fetch();
if (!$alumni) { flash('danger', 'Data alumni tidak ditemukan.'); redirect('alumni.php'); }
$pageTitle = 'Detail Alumni';
$appStmt = $pdo->prepare("SELECT ja.*, j.title, c.nama_perusahaan FROM job_applications ja LEFT JOIN job_vacancies j ON j.id=ja.job_id LEFT JOIN companies c ON c.id=COALESCE(ja.company_id,j.company_id) WHERE ja.alumni_id=? ORDER BY ja.applied_date DESC");
$appStmt->execute([$id]);
$applications = $appStmt->fetchAll();
$intStmt = $pdo->prepare('SELECT * FROM interactions WHERE alumni_id=? ORDER BY interaction_date DESC');
$intStmt->execute([$id]);
$interactions = $intStmt->fetchAll();
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading"><div class="page-heading-copy"><span class="page-icon"><i class="bi bi-person-badge"></i></span><div><p class="eyebrow mb-1">Profil Alumni</p><h1 class="h3 mb-1"><?= e($alumni['nama']) ?></h1><p class="text-muted mb-0"><?= e($alumni['program_studi']) ?> • Angkatan <?= e($alumni['angkatan']) ?> • Lulus <?= e($alumni['tahun_lulus']) ?></p></div></div><div class="heading-actions"><a class="btn btn-outline-primary btn-sm" href="alumni_form.php?id=<?= e($alumni['id']) ?>"><i class="bi bi-pencil"></i> Edit</a><a class="btn btn-light btn-sm" href="alumni.php"><i class="bi bi-arrow-left"></i> Kembali</a></div></div>
<div class="row g-3 mt-1">
  <div class="col-lg-4">
    <section class="panel h-100">
      <h2 class="h5 mb-3 section-title"><i class="bi bi-info-circle"></i><span>Informasi Utama</span></h2>
      <dl class="readonly-detail">
        <dt>NIM</dt><dd><?= e($alumni['nim']) ?></dd>
        <dt>Email</dt><dd><?= e($alumni['email']) ?></dd>
        <dt>Telepon/WA</dt><dd><?= e($alumni['phone'] ?: '-') ?></dd>
        <dt>Jenis Kelamin</dt><dd><?= e($alumni['gender'] ?: '-') ?></dd>
        <dt>Status Kerja</dt><dd><span class="badge <?= e(badge_class($alumni['status_kerja'])) ?>"><?= e($alumni['status_kerja']) ?></span></dd>
        <dt>Perusahaan</dt><dd><?= e($alumni['current_company'] ?: '-') ?></dd>
        <dt>Posisi</dt><dd><?= e($alumni['current_position'] ?: '-') ?></dd>
        <dt>LinkedIn/Portofolio</dt><dd><?= $alumni['linkedin'] ? '<a target="_blank" href="'.e($alumni['linkedin']).'">'.e($alumni['linkedin']).'</a>' : '-' ?></dd>
        <dt>Alamat</dt><dd><?= nl2br(e($alumni['alamat'] ?: '-')) ?></dd>
      </dl>
    </section>
  </div>
  <div class="col-lg-8">
    <section class="panel mb-3">
      <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-kanban"></i><span>Riwayat Pelacakan Kerja</span></h2><p class="text-muted mb-0">Lamaran dan status penempatan kerja alumni.</p></div><a class="btn btn-primary btn-sm" href="application_form.php?alumni_id=<?= e($alumni['id']) ?>">Tambah Tracking</a></div>
      <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Lowongan/Perusahaan</th><th>Tanggal</th><th>Status</th><th>Mulai Kerja</th><th>Gaji</th></tr></thead><tbody><?php if (!$applications): ?><tr><td colspan="5" class="text-center text-muted py-3">Belum ada data pelacakan.</td></tr><?php endif; ?><?php foreach ($applications as $app): ?><tr><td><div><?= e($app['title'] ?: 'Lamaran langsung') ?></div><div class="small-muted"><?= e($app['nama_perusahaan'] ?: '-') ?></div></td><td><?= e(date_id($app['applied_date'])) ?></td><td><span class="badge <?= e(badge_class($app['status'])) ?>"><?= e($app['status']) ?></span></td><td><?= e(date_id($app['start_work_date'])) ?></td><td><?= e(rupiah($app['salary'])) ?></td></tr><?php endforeach; ?></tbody></table></div>
    </section>
    <section class="panel">
      <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-chat-dots"></i><span>Hubungan Alumni</span></h2><p class="text-muted mb-0">Catatan komunikasi, tracer study, dan tindak lanjut.</p></div><a class="btn btn-primary btn-sm" href="interaction_form.php?alumni_id=<?= e($alumni['id']) ?>">Tambah Interaksi</a></div>
      <div class="timeline"><?php if (!$interactions): ?><p class="text-muted mb-0">Belum ada interaksi.</p><?php endif; ?><?php foreach ($interactions as $in): ?><div class="timeline-item"><span class="timeline-marker"></span><div class="timeline-content"><div class="d-flex justify-content-between gap-2"><strong><?= e($in['subject']) ?></strong><span class="badge <?= e(badge_class($in['status'])) ?>"><?= e($in['status']) ?></span></div><div class="small-muted mb-1"><?= e($in['interaction_type']) ?> • <?= e(date_id($in['interaction_date'])) ?><?= $in['follow_up_date'] ? ' • Follow up: ' . e(date_id($in['follow_up_date'])) : '' ?></div><p class="mb-0"><?= nl2br(e($in['notes'])) ?></p></div></div><?php endforeach; ?></div>
    </section>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
