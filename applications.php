<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();
$pageTitle = 'Pelacakan Kerja';
$q = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$where=[];$params=[];
if($q!==''){ $where[]='(a.nama LIKE ? OR a.nim LIKE ? OR j.title LIKE ? OR c.nama_perusahaan LIKE ? OR a.program_studi LIKE ?)'; $like="%$q%"; array_push($params,$like,$like,$like,$like,$like);}
if($status!==''){ $where[]='ja.status=?'; $params[]=$status;}
$sql="SELECT ja.*, a.nama, a.nim, a.program_studi, j.title, c.nama_perusahaan FROM job_applications ja JOIN alumni a ON a.id=ja.alumni_id LEFT JOIN job_vacancies j ON j.id=ja.job_id LEFT JOIN companies c ON c.id=COALESCE(ja.company_id,j.company_id)".($where?' WHERE '.implode(' AND ',$where):'')." ORDER BY ja.applied_date DESC, ja.id DESC";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$apps=$stmt->fetchAll();
$statusList=['Lamaran Masuk','Diproses','Interview','Diterima','Ditolak','Kontrak'];
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading"><div class="page-heading-copy"><span class="page-icon"><i class="bi bi-kanban"></i></span><div><p class="eyebrow mb-1">Tracking Karier</p><h1 class="h3 mb-1">Pelacakan Kerja Alumni</h1><p class="text-muted mb-0">Pantau proses lamaran, interview, diterima, kontrak, sampai informasi gaji dan tanggal mulai kerja.</p></div></div><div class="heading-actions"><a href="application_form.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Tambah Tracking</a></div></div>
<section class="panel mt-3">
<form class="search-filter mb-3" method="get"><div><label class="form-label">Kata kunci</label><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Alumni, NIM, lowongan, perusahaan"></div><div><label class="form-label">Status</label><select class="form-select" name="status"><option value="">Semua Status</option><?php foreach($statusList as $s): ?><option value="<?= e($s) ?>" <?= selected($status,$s) ?>><?= e($s) ?></option><?php endforeach; ?></select></div><div><button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Filter</button> <a class="btn btn-light" href="applications.php">Reset</a></div></form>
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Alumni</th><th>Lowongan/Perusahaan</th><th>Tanggal Lamar</th><th>Status</th><th>Mulai Kerja</th><th>Gaji</th><th class="text-end">Aksi</th></tr></thead><tbody><?php if(!$apps): ?><tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif; ?><?php foreach($apps as $app): ?><tr><td><div class="fw-semibold"><?= e($app['nama']) ?></div><div class="small-muted"><?= e($app['nim']) ?> • <?= e($app['program_studi']) ?></div></td><td><div><?= e($app['title'] ?: 'Lamaran langsung') ?></div><div class="small-muted"><?= e($app['nama_perusahaan'] ?: '-') ?></div></td><td><?= e(date_id($app['applied_date'])) ?></td><td><span class="badge <?= e(badge_class($app['status'])) ?>"><?= e($app['status']) ?></span></td><td><?= e(date_id($app['start_work_date'])) ?></td><td><?= e(rupiah($app['salary'])) ?></td><td class="text-end"><div class="action-buttons"><a class="btn btn-outline-primary btn-sm btn-icon" href="application_form.php?id=<?= e($app['id']) ?>"><i class="bi bi-pencil"></i></a><a class="btn btn-outline-danger btn-sm btn-icon" href="application_delete.php?id=<?= e($app['id']) ?>" onclick="return confirm('Hapus data tracking ini?')"><i class="bi bi-trash"></i></a></div></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
