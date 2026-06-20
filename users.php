<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();
$pageTitle='Admin User';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$role=trim($_POST['role']??'Career Officer');$pass=$_POST['password']??'';
    if($name===''||$email===''||strlen($pass)<6){$error='Nama, email, dan password minimal 6 karakter wajib diisi.';}
    else{try{$stmt=$pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');$stmt->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),$role]);flash('success','Admin user berhasil ditambahkan.');redirect('users.php');}catch(PDOException $e){$error='Email sudah digunakan atau data tidak valid.';}}
}
$users=$pdo->query('SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC')->fetchAll();
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading"><div class="page-heading-copy"><span class="page-icon"><i class="bi bi-person-gear"></i></span><div><p class="eyebrow mb-1">Access Management</p><h1 class="h3 mb-1">Admin User</h1><p class="text-muted mb-0">Kelola akun admin yang dapat mengakses sistem alumni dan career center.</p></div></div></div>
<div class="row g-3 mt-1"><div class="col-lg-4"><form method="post" class="panel h-100"><h2 class="h5 mb-3 section-title"><i class="bi bi-person-plus"></i><span>Tambah Admin</span></h2><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="name" required></div><div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div><div class="mb-3"><label class="form-label">Role</label><select class="form-select" name="role"><option>Administrator</option><option>Career Officer</option><option>Alumni Relation</option></select></div><div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" minlength="6" required></div><button class="btn btn-primary w-100" type="submit"><i class="bi bi-save"></i> Simpan Admin</button></form></div><div class="col-lg-8"><section class="panel h-100"><div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-people"></i><span>Daftar Admin</span></h2><p class="text-muted mb-0">Akun aktif yang tersimpan di database.</p></div></div><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead><tbody><?php foreach($users as $u): ?><tr><td class="fw-semibold"><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><span class="badge text-bg-primary"><?= e($u['role']) ?></span></td><td><?= e(date('d M Y',strtotime($u['created_at']))) ?></td><td class="text-end"><?php if((int)$u['id'] !== (int)($_SESSION['user']['id']??0)): ?><a class="btn btn-outline-danger btn-sm btn-icon" href="user_delete.php?id=<?= e($u['id']) ?>" onclick="return confirm('Hapus admin ini?')"><i class="bi bi-trash"></i></a><?php else: ?><span class="small-muted">Sedang login</span><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></section></div></div>
<?php include __DIR__ . '/partials/footer.php'; ?>
