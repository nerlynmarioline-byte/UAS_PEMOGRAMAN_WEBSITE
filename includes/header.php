<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php
require_once __DIR__ . "/ikon.php";
$area = $_SESSION['role'] === 'admin' ? '../admin/' : '../pages/';
$halaman = basename($_SERVER['SCRIPT_NAME']);
$menu = [['dashboard.php', $area . 'dashboard.php', 'home', 'Dashboard']];
if ($_SESSION['role'] === 'admin') {
    $menu[] = ['kategori.php', '../admin/kategori.php', 'tag', 'Kategori'];
    $menu[] = ['akun.php', '../admin/akun.php', 'users', 'Kelola Akun'];
} else {
    $menu[] = ['buat.php', '../pages/buat.php', 'plus', 'Buat Pengaduan'];
}
$menu[] = ['profil.php', '../akun/profil.php', 'gear', 'Pengaturan Akun'];
$aktif = $halaman === 'detail.php' ? 'dashboard.php' : $halaman;
?>
<aside class="sidebar">
    <div class="brand">
        <span class="logo"><?= ikon('pesan'); ?></span>
        <span><b>PM Pengaduan</b><span>Layanan Mahasiswa</span></span>
    </div>
    <nav class="menu">
        <?php foreach ($menu as [$file, $url, $ic, $label]): ?>
            <a href="<?= $url; ?>" class="<?= $aktif === $file ? 'active' : ''; ?>"><?= ikon($ic); ?><?= $label; ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="user">
        <div class="user-info">
            <span class="avatar"><?= e(mb_strtoupper(mb_substr($_SESSION['nama'], 0, 1))); ?></span>
            <span><b><?= e($_SESSION['nama']); ?></b><small><?= e($_SESSION['role']); ?></small></span>
        </div>
        <a class="logout" href="../auth/logout.php"><?= ikon('keluar'); ?>Logout</a>
    </div>
</aside>
<div class="main">
<main class="container">
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert <?= e($_SESSION['flash'][0]); ?>"><?= e($_SESSION['flash'][1]); ?></div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
