<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();
$pageTitle = 'Lowongan Kerja';
$q = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$where = [];
$params = [];
if ($q !== '') { $where[] = '(j.title LIKE ? OR c.nama_perusahaan LIKE ? OR j.location LIKE ? OR j.requirements LIKE ?)'; $like="%$q%"; array_push($params,$like,$like,$like,$like); }
if ($status !== '') { $where[] = 'j.status = ?'; $params[] = $status; }
$sql = "SELECT j.*, c.nama_perusahaan, c.sektor, COUNT(ja.id) total_applications FROM job_vacancies j JOIN companies c ON c.id=j.company_id LEFT JOIN job_applications ja ON ja.job_id=j.id" . ($where ? ' WHERE '.implode(' AND ', $where) : '') . " GROUP BY j.id ORDER BY j.created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $jobs = $stmt->fetchAll();
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading"><div class="page-heading-copy"><span class="page-icon"><i class="bi bi-briefcase"></i></span><div><p class="eyebrow mb-1">Career Center</p><h1 class="h3 mb-1">Lowongan Kerja</h1><p class="text-muted mb-0">Kelola lowongan dari perusahaan mitra untuk alumni.</p></div></div><div class="heading-actions"><a href="job_form.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Tambah Lowongan</a></div></div>
<section class="panel mt-3">
  <form class="search-filter mb-3" method="get"><div><label class="form-label">Kata kunci</label><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Judul, perusahaan, lokasi"></div><div><label class="form-label">Status</label><select class="form-select" name="status"><option value="">Semua</option><option value="Open" <?= selected($status,'Open') ?>>Open</option><option value="Closed" <?= selected($status,'Closed') ?>>Closed</option></select></div><div><button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Filter</button> <a class="btn btn-light" href="jobs.php">Reset</a></div></form>
  <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Lowongan</th><th>Perusahaan</th><th>Lokasi</th><th>Gaji</th><th>Deadline</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody><?php if (!$jobs): ?><tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif; ?><?php foreach ($jobs as $j): ?><tr><td><div class="fw-semibold"><?= e($j['title']) ?></div><div class="small-muted"><?= e($j['position_type']) ?> • <?= e($j['total_applications']) ?> pelamar</div></td><td><div><?= e($j['nama_perusahaan']) ?></div><div class="small-muted"><?= e($j['sektor'] ?: '-') ?></div></td><td><?= e($j['location'] ?: '-') ?></td><td><?= e(rupiah($j['salary_min'])) ?> - <?= e(rupiah($j['salary_max'])) ?></td><td><?= e(date_id($j['deadline'])) ?></td><td><span class="badge <?= e(badge_class($j['status'])) ?>"><?= e($j['status']) ?></span></td><td class="text-end"><div class="action-buttons"><a class="btn btn-outline-success btn-sm btn-icon" title="Tambah Lamaran" href="application_form.php?job_id=<?= e($j['id']) ?>"><i class="bi bi-person-check"></i></a><a class="btn btn-outline-primary btn-sm btn-icon" href="job_form.php?id=<?= e($j['id']) ?>"><i class="bi bi-pencil"></i></a><a class="btn btn-outline-danger btn-sm btn-icon" href="job_delete.php?id=<?= e($j['id']) ?>" onclick="return confirm('Hapus lowongan ini?')"><i class="bi bi-trash"></i></a></div></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
