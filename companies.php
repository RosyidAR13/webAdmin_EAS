<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();
$pageTitle = 'Perusahaan Mitra';
$q = trim($_GET['q'] ?? '');
$params = [];
$where = '';
if ($q !== '') {
    $where = 'WHERE nama_perusahaan LIKE ? OR sektor LIKE ? OR pic_name LIKE ? OR email LIKE ?';
    $like = "%$q%";
    $params = [$like, $like, $like, $like];
}
$stmt = $pdo->prepare("SELECT c.*, COUNT(j.id) total_jobs FROM companies c LEFT JOIN job_vacancies j ON j.company_id=c.id $where GROUP BY c.id ORDER BY c.nama_perusahaan ASC");
$stmt->execute($params);
$companies = $stmt->fetchAll();
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading"><div class="page-heading-copy"><span class="page-icon"><i class="bi bi-building"></i></span><div><p class="eyebrow mb-1">Kemitraan Karier</p><h1 class="h3 mb-1">Perusahaan Mitra</h1><p class="text-muted mb-0">Kelola perusahaan, PIC rekrutmen, dan sumber lowongan kerja alumni.</p></div></div><div class="heading-actions"><a href="company_form.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Tambah Perusahaan</a></div></div>
<section class="panel mt-3">
  <form class="search-filter mb-3" method="get"><div><label class="form-label">Kata kunci</label><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Nama, sektor, PIC, email"></div><div><button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Cari</button> <a class="btn btn-light" href="companies.php">Reset</a></div></form>
  <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Nama Perusahaan</th><th>Sektor</th><th>Kontak</th><th>PIC</th><th>Lowongan</th><th class="text-end">Aksi</th></tr></thead><tbody><?php if (!$companies): ?><tr><td colspan="6" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif; ?><?php foreach ($companies as $c): ?><tr><td><div class="fw-semibold"><?= e($c['nama_perusahaan']) ?></div><div class="small-muted"><?= $c['website'] ? '<a target="_blank" href="'.e($c['website']).'">'.e($c['website']).'</a>' : '-' ?></div></td><td><?= e($c['sektor'] ?: '-') ?></td><td><div><?= e($c['email'] ?: '-') ?></div><div class="small-muted"><?= e($c['phone'] ?: '') ?></div></td><td><?= e($c['pic_name'] ?: '-') ?></td><td><span class="badge text-bg-primary"><?= e($c['total_jobs']) ?> lowongan</span></td><td class="text-end"><div class="action-buttons"><a class="btn btn-outline-primary btn-sm btn-icon" href="company_form.php?id=<?= e($c['id']) ?>"><i class="bi bi-pencil"></i></a><a class="btn btn-outline-danger btn-sm btn-icon" href="company_delete.php?id=<?= e($c['id']) ?>" onclick="return confirm('Hapus perusahaan ini beserta lowongannya?')"><i class="bi bi-trash"></i></a></div></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
