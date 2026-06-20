<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();
$id=$_GET['id']??null;if($id){$stmt=$pdo->prepare('DELETE FROM job_applications WHERE id=?');$stmt->execute([$id]);flash('success','Data pelacakan berhasil dihapus.');}redirect('applications.php');
