<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();

if (isset($_GET['export']) && $_GET['export'] === 'alumni') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=laporan_alumni.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['NIM','Nama','Email','Program Studi','Angkatan','Tahun Lulus','Status Kerja','Perusahaan','Posisi']);
    foreach ($pdo->query('SELECT nim,nama,email,program_studi,angkatan,tahun_lulus,status_kerja,current_company,current_position FROM alumni ORDER BY tahun_lulus DESC,nama') as $row) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

$pageTitle='Laporan';
$totalAlumni=(int)$pdo->query('SELECT COUNT(*) FROM alumni')->fetchColumn();
$totalBekerja=(int)$pdo->query("SELECT COUNT(*) FROM alumni WHERE status_kerja='Bekerja'")->fetchColumn();
$totalLamar=(int)$pdo->query('SELECT COUNT(*) FROM job_applications')->fetchColumn();
$totalDiterima=(int)$pdo->query("SELECT COUNT(*) FROM job_applications WHERE status IN ('Diterima','Kontrak')")->fetchColumn();
$rateBekerja=$totalAlumni?round($totalBekerja/$totalAlumni*100):0;
$rateDiterima=$totalLamar?round($totalDiterima/$totalLamar*100):0;
$byProdi=$pdo->query('SELECT program_studi, COUNT(*) total, SUM(status_kerja="Bekerja") bekerja FROM alumni GROUP BY program_studi ORDER BY total DESC')->fetchAll();
$byYear=$pdo->query('SELECT tahun_lulus, COUNT(*) total, SUM(status_kerja="Bekerja") bekerja FROM alumni GROUP BY tahun_lulus ORDER BY tahun_lulus DESC')->fetchAll();
$appStatus=$pdo->query('SELECT status, COUNT(*) total FROM job_applications GROUP BY status ORDER BY total DESC')->fetchAll();
$followUps=$pdo->query("SELECT i.*, a.nama FROM interactions i JOIN alumni a ON a.id=i.alumni_id WHERE i.status IN ('Pending','Follow Up') ORDER BY i.follow_up_date IS NULL, i.follow_up_date ASC LIMIT 8")->fetchAll();
include __DIR__ . '/partials/header.php';
?>
<div class="page-heading"><div class="page-heading-copy"><span class="page-icon"><i class="bi bi-bar-chart-line"></i></span><div><p class="eyebrow mb-1">Reporting</p><h1 class="h3 mb-1">Laporan Alumni dan Pelacakan Kerja</h1><p class="text-muted mb-0">Ringkasan status kerja alumni, efektivitas lamaran, dan tindak lanjut hubungan alumni.</p></div></div><div class="heading-actions"><a href="reports.php?export=alumni" class="btn btn-outline-secondary btn-sm"><i class="bi bi-download"></i> Export CSV Alumni</a></div></div>
<section class="row g-3 mt-1"><div class="col-md-3"><div class="report-box"><div class="small-muted">Total Alumni</div><h2><?= e($totalAlumni) ?></h2></div></div><div class="col-md-3"><div class="report-box"><div class="small-muted">Rasio Bekerja</div><h2><?= e($rateBekerja) ?>%</h2><div class="progress progress-thin"><div class="progress-bar" style="width:<?= e($rateBekerja) ?>%"></div></div></div></div><div class="col-md-3"><div class="report-box"><div class="small-muted">Total Lamaran</div><h2><?= e($totalLamar) ?></h2></div></div><div class="col-md-3"><div class="report-box"><div class="small-muted">Lamaran Diterima/Kontrak</div><h2><?= e($rateDiterima) ?>%</h2><div class="progress progress-thin"><div class="progress-bar" style="width:<?= e($rateDiterima) ?>%"></div></div></div></div></section>
<section class="row g-3 mt-1"><div class="col-lg-6"><div class="panel h-100"><div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-diagram-3"></i><span>Alumni per Program Studi</span></h2><p class="text-muted mb-0">Perbandingan total alumni dan alumni bekerja.</p></div></div><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Program Studi</th><th>Total</th><th>Bekerja</th><th>Persentase</th></tr></thead><tbody><?php foreach($byProdi as $r): $p=$r['total']?round($r['bekerja']/$r['total']*100):0; ?><tr><td><?= e($r['program_studi']) ?></td><td><?= e($r['total']) ?></td><td><?= e($r['bekerja']) ?></td><td><div class="d-flex align-items-center gap-2"><div class="progress progress-thin flex-grow-1"><div class="progress-bar" style="width:<?= e($p) ?>%"></div></div><span><?= e($p) ?>%</span></div></td></tr><?php endforeach; ?></tbody></table></div></div></div><div class="col-lg-6"><div class="panel h-100"><div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-calendar2-check"></i><span>Alumni per Tahun Lulus</span></h2><p class="text-muted mb-0">Rekap alumni berdasarkan tahun kelulusan.</p></div></div><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Tahun Lulus</th><th>Total</th><th>Bekerja</th><th>Rasio</th></tr></thead><tbody><?php foreach($byYear as $r): $p=$r['total']?round($r['bekerja']/$r['total']*100):0; ?><tr><td><?= e($r['tahun_lulus']) ?></td><td><?= e($r['total']) ?></td><td><?= e($r['bekerja']) ?></td><td><?= e($p) ?>%</td></tr><?php endforeach; ?></tbody></table></div></div></div></section>
<section class="row g-3 mt-1"><div class="col-lg-5"><div class="panel h-100"><div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-kanban"></i><span>Status Lamaran</span></h2><p class="text-muted mb-0">Rekap status pelacakan kerja.</p></div></div><?php foreach($appStatus as $s): $p=$totalLamar?round($s['total']/$totalLamar*100):0; ?><div class="mb-3"><div class="d-flex justify-content-between"><strong><?= e($s['status']) ?></strong><span><?= e($s['total']) ?> data</span></div><div class="progress progress-thin"><div class="progress-bar" style="width:<?= e($p) ?>%"></div></div></div><?php endforeach; ?></div></div><div class="col-lg-7"><div class="panel h-100"><div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-bell"></i><span>Daftar Follow Up</span></h2><p class="text-muted mb-0">Interaksi alumni yang masih perlu ditindaklanjuti.</p></div></div><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Alumni</th><th>Subjek</th><th>Follow Up</th><th>Status</th></tr></thead><tbody><?php if(!$followUps): ?><tr><td colspan="4" class="text-center text-muted py-3">Tidak ada follow up aktif.</td></tr><?php endif; ?><?php foreach($followUps as $f): ?><tr><td><?= e($f['nama']) ?></td><td><?= e($f['subject']) ?></td><td><?= e(date_id($f['follow_up_date'])) ?></td><td><span class="badge <?= e(badge_class($f['status'])) ?>"><?= e($f['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></div></div></section>
<?php include __DIR__ . '/partials/footer.php'; ?>
