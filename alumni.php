<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();

$pageTitle = 'Data Alumni';
$q = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$prodi = trim($_GET['prodi'] ?? '');
$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(nim LIKE ? OR nama LIKE ? OR email LIKE ? OR program_studi LIKE ? OR current_company LIKE ? OR current_position LIKE ?)';
    $like = "%$q%";
    array_push($params, $like, $like, $like, $like, $like, $like);
}
if ($status !== '') {
    $where[] = 'status_kerja = ?';
    $params[] = $status;
}
if ($prodi !== '') {
    $where[] = 'program_studi = ?';
    $params[] = $prodi;
}
$sql = 'SELECT * FROM alumni' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY tahun_lulus DESC, nama ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$alumni = $stmt->fetchAll();
$programs = $pdo->query('SELECT DISTINCT program_studi FROM alumni ORDER BY program_studi')->fetchAll(PDO::FETCH_COLUMN);
$statusList = ['Bekerja','Mencari Kerja','Wirausaha','Studi Lanjut','Belum Terdata'];
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading">
  <div class="page-heading-copy"><span class="page-icon"><i class="bi bi-mortarboard"></i></span><div><p class="eyebrow mb-1">Master Data</p><h1 class="h3 mb-1">Data Alumni</h1><p class="text-muted mb-0">Kelola identitas alumni, status kerja, perusahaan saat ini, dan kontak alumni.</p></div></div>
  <div class="heading-actions"><a href="alumni_form.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Tambah Alumni</a></div>
</div>

<section class="panel mt-3">
  <form class="search-filter mb-3" method="get">
    <div><label class="form-label">Kata kunci</label><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Nama, NIM, email, perusahaan"></div>
    <div><label class="form-label">Status</label><select class="form-select" name="status"><option value="">Semua Status</option><?php foreach ($statusList as $s): ?><option value="<?= e($s) ?>" <?= selected($status, $s) ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
    <div><label class="form-label">Program Studi</label><select class="form-select" name="prodi"><option value="">Semua Prodi</option><?php foreach ($programs as $p): ?><option value="<?= e($p) ?>" <?= selected($prodi, $p) ?>><?= e($p) ?></option><?php endforeach; ?></select></div>
    <div><button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Filter</button> <a class="btn btn-light" href="alumni.php">Reset</a></div>
  </form>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>NIM</th><th>Nama Alumni</th><th>Prodi</th><th>Lulus</th><th>Status Kerja</th><th>Posisi Saat Ini</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
        <?php if (!$alumni): ?><tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif; ?>
        <?php foreach ($alumni as $row): ?>
          <tr>
            <td class="fw-semibold"><?= e($row['nim']) ?></td>
            <td><div class="fw-semibold"><?= e($row['nama']) ?></div><div class="small-muted"><?= e($row['email']) ?><?= $row['phone'] ? ' • ' . e($row['phone']) : '' ?></div></td>
            <td><?= e($row['program_studi']) ?></td>
            <td><?= e($row['tahun_lulus']) ?></td>
            <td><span class="badge <?= e(badge_class($row['status_kerja'])) ?>"><?= e($row['status_kerja']) ?></span></td>
            <td><div><?= e($row['current_position'] ?: '-') ?></div><div class="small-muted"><?= e($row['current_company'] ?: '') ?></div></td>
            <td class="text-end"><div class="action-buttons"><a class="btn btn-light btn-sm btn-icon" title="Detail" href="alumni_view.php?id=<?= e($row['id']) ?>"><i class="bi bi-eye"></i></a><a class="btn btn-outline-primary btn-sm btn-icon" title="Edit" href="alumni_form.php?id=<?= e($row['id']) ?>"><i class="bi bi-pencil"></i></a><a class="btn btn-outline-danger btn-sm btn-icon" title="Hapus" href="alumni_delete.php?id=<?= e($row['id']) ?>" onclick="return confirm('Hapus data alumni ini?')"><i class="bi bi-trash"></i></a></div></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
