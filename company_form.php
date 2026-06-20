<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();
$id = $_GET['id'] ?? null;
$isEdit = (bool)$id;
$pageTitle = $isEdit ? 'Edit Perusahaan' : 'Tambah Perusahaan';
$data = ['nama_perusahaan'=>'','sektor'=>'','email'=>'','phone'=>'','website'=>'','pic_name'=>'','alamat'=>''];
if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM companies WHERE id=?');
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    if (!$data) { flash('danger', 'Data perusahaan tidak ditemukan.'); redirect('companies.php'); }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = [trim($_POST['nama_perusahaan'] ?? ''), null_if_empty(trim($_POST['sektor'] ?? '')), null_if_empty(trim($_POST['email'] ?? '')), null_if_empty(trim($_POST['phone'] ?? '')), null_if_empty(trim($_POST['website'] ?? '')), null_if_empty(trim($_POST['pic_name'] ?? '')), null_if_empty(trim($_POST['alamat'] ?? ''))];
    if ($isEdit) { $payload[] = $id; $stmt = $pdo->prepare('UPDATE companies SET nama_perusahaan=?, sektor=?, email=?, phone=?, website=?, pic_name=?, alamat=? WHERE id=?'); $stmt->execute($payload); flash('success','Data perusahaan berhasil diperbarui.'); }
    else { $stmt = $pdo->prepare('INSERT INTO companies (nama_perusahaan,sektor,email,phone,website,pic_name,alamat) VALUES (?,?,?,?,?,?,?)'); $stmt->execute($payload); flash('success','Data perusahaan berhasil ditambahkan.'); }
    redirect('companies.php');
}
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading"><div class="page-heading-copy"><span class="page-icon"><i class="bi bi-building-add"></i></span><div><p class="eyebrow mb-1">Form Perusahaan</p><h1 class="h3 mb-1"><?= e($pageTitle) ?></h1><p class="text-muted mb-0">Isi data perusahaan dan kontak PIC untuk kerja sama penempatan alumni.</p></div></div><div class="heading-actions"><a href="companies.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div></div>
<form method="post" class="panel mt-3"><div class="row g-3"><div class="col-md-6"><label class="form-label">Nama Perusahaan</label><input class="form-control" name="nama_perusahaan" required value="<?= e(post_value('nama_perusahaan', $data['nama_perusahaan'])) ?>"></div><div class="col-md-6"><label class="form-label">Sektor/Industri</label><input class="form-control" name="sektor" value="<?= e(post_value('sektor', $data['sektor'])) ?>"></div><div class="col-md-4"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= e(post_value('email', $data['email'])) ?>"></div><div class="col-md-4"><label class="form-label">Telepon</label><input class="form-control" name="phone" value="<?= e(post_value('phone', $data['phone'])) ?>"></div><div class="col-md-4"><label class="form-label">Website</label><input class="form-control" name="website" value="<?= e(post_value('website', $data['website'])) ?>"></div><div class="col-md-6"><label class="form-label">PIC Rekrutmen</label><input class="form-control" name="pic_name" value="<?= e(post_value('pic_name', $data['pic_name'])) ?>"></div><div class="col-md-6"><label class="form-label">Alamat</label><textarea class="form-control" name="alamat" rows="2"><?= e(post_value('alamat', $data['alamat'])) ?></textarea></div></div><div class="mt-4 d-flex gap-2"><button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Simpan</button><a class="btn btn-light" href="companies.php">Batal</a></div></form>
<?php include __DIR__ . '/partials/footer.php'; ?>
