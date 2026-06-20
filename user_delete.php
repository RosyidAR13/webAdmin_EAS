<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_login();
$id=$_GET['id']??null;
if($id && (int)$id !== (int)($_SESSION['user']['id']??0)){$stmt=$pdo->prepare('DELETE FROM users WHERE id=?');$stmt->execute([$id]);flash('success','Admin user berhasil dihapus.');}
redirect('users.php');
