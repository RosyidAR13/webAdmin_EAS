<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();

$id = $_GET['id'] ?? null;
$isEdit = (bool)$id;
$pageTitle = $isEdit ? 'Edit Alumni' : 'Tambah Alumni';
$statusList = ['Bekerja','Mencari Kerja','Wirausaha','Studi Lanjut','Belum Terdata'];
$genderList = ['Laki-laki','Perempuan'];
$data = [
    'nim'=>'','nama'=>'','email'=>'','phone'=>'','program_studi'=>'','angkatan'=>date('Y'),'tahun_lulus'=>date('Y'),
    'gender'=>'','alamat'=>'','status_kerja'=>'Belum Terdata','current_company'=>'','current_position'=>'','linkedin'=>''
];
if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM alumni WHERE id = ?');
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    if (!$data) { flash('danger', 'Data alumni tidak ditemukan.'); redirect('alumni.php'); }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = [
        trim($_POST['nim'] ?? ''), trim($_POST['nama'] ?? ''), trim($_POST['email'] ?? ''), null_if_empty(trim($_POST['phone'] ?? '')),
        trim($_POST['program_studi'] ?? ''), $_POST['angkatan'] ?? null, $_POST['tahun_lulus'] ?? null, null_if_empty($_POST['gender'] ?? ''),
        null_if_empty(trim($_POST['alamat'] ?? '')), $_POST['status_kerja'] ?? 'Belum Terdata', null_if_empty(trim($_POST['current_company'] ?? '')),
        null_if_empty(trim($_POST['current_position'] ?? '')), null_if_empty(trim($_POST['linkedin'] ?? ''))
    ];
    try {
        if ($isEdit) {
            $payload[] = $id;
            $stmt = $pdo->prepare('UPDATE alumni SET nim=?, nama=?, email=?, phone=?, program_studi=?, angkatan=?, tahun_lulus=?, gender=?, alamat=?, status_kerja=?, current_company=?, current_position=?, linkedin=? WHERE id=?');
            $stmt->execute($payload);
            flash('success', 'Data alumni berhasil diperbarui.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO alumni (nim,nama,email,phone,program_studi,angkatan,tahun_lulus,gender,alamat,status_kerja,current_company,current_position,linkedin) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute($payload);
            flash('success', 'Data alumni berhasil ditambahkan.');
        }
        redirect('alumni.php');
    } catch (PDOException $e) {
        flash('danger', 'Gagal menyimpan data. Pastikan NIM belum digunakan.');
    }
}
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading"><div class="page-heading-copy"><span class="page-icon"><i class="bi bi-person-vcard"></i></span><div><p class="eyebrow mb-1">Form Alumni</p><h1 class="h3 mb-1"><?= e($pageTitle) ?></h1><p class="text-muted mb-0">Isi data identitas dan informasi karier alumni secara lengkap.</p></div></div><div class="heading-actions"><a href="alumni.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div></div>
<form method="post" class="panel mt-3">
  <div class="form-section-title">Identitas Alumni</div>
  <div class="row g-3">
    <div class="col-md-4"><label class="form-label">NIM</label><input class="form-control" name="nim" required value="<?= e(post_value('nim', $data['nim'])) ?>"></div>
    <div class="col-md-8"><label class="form-label">Nama Lengkap</label><input class="form-control" name="nama" required value="<?= e(post_value('nama', $data['nama'])) ?>"></div>
    <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required value="<?= e(post_value('email', $data['email'])) ?>"></div>
    <div class="col-md-6"><label class="form-label">No. Telepon/WA</label><input class="form-control" name="phone" value="<?= e(post_value('phone', $data['phone'])) ?>"></div>
    <div class="col-md-4"><label class="form-label">Program Studi</label><input class="form-control" name="program_studi" required value="<?= e(post_value('program_studi', $data['program_studi'])) ?>"></div>
    <div class="col-md-4"><label class="form-label">Angkatan</label><input class="form-control" type="number" name="angkatan" min="1990" max="2099" required value="<?= e(post_value('angkatan', $data['angkatan'])) ?>"></div>
    <div class="col-md-4"><label class="form-label">Tahun Lulus</label><input class="form-control" type="number" name="tahun_lulus" min="1990" max="2099" required value="<?= e(post_value('tahun_lulus', $data['tahun_lulus'])) ?>"></div>
    <div class="col-md-4"><label class="form-label">Jenis Kelamin</label><select class="form-select" name="gender"><option value="">Pilih</option><?php foreach ($genderList as $g): ?><option value="<?= e($g) ?>" <?= selected(post_value('gender', $data['gender']), $g) ?>><?= e($g) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-8"><label class="form-label">LinkedIn/Portofolio</label><input class="form-control" name="linkedin" value="<?= e(post_value('linkedin', $data['linkedin'])) ?>"></div>
    <div class="col-12"><label class="form-label">Alamat</label><textarea class="form-control" name="alamat" rows="2"><?= e(post_value('alamat', $data['alamat'])) ?></textarea></div>
  </div>
  <hr class="my-4">
  <div class="form-section-title">Informasi Karier</div>
  <div class="row g-3">
    <div class="col-md-4"><label class="form-label">Status Kerja</label><select class="form-select" name="status_kerja" required><?php foreach ($statusList as $s): ?><option value="<?= e($s) ?>" <?= selected(post_value('status_kerja', $data['status_kerja']), $s) ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">Perusahaan Saat Ini</label><input class="form-control" name="current_company" value="<?= e(post_value('current_company', $data['current_company'])) ?>"></div>
    <div class="col-md-4"><label class="form-label">Posisi Saat Ini</label><input class="form-control" name="current_position" value="<?= e(post_value('current_position', $data['current_position'])) ?>"></div>
  </div>
  <div class="mt-4 d-flex gap-2"><button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Simpan</button><a class="btn btn-light" href="alumni.php">Batal</a></div>
</form>
<?php include __DIR__ . '/partials/footer.php'; ?>
