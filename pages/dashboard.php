<?php
require_once "../includes/functions.php";
requireRole("mahasiswa");

$stat = statistik($_SESSION['user_id']);
$daftar = cariPengaduan($_SESSION['user_id']);
$kategori = rows("SELECT * FROM categories ORDER BY nama_kategori");

$title = "Dashboard Mahasiswa";
require "../includes/header.php";
?>
<div class="page-head">
    <div><h1>Halo, <?= e($_SESSION['nama']); ?></h1><p>Pantau pengaduan yang sudah kamu kirim.</p></div>
    <a class="btn" href="buat.php"><?= ikon('plus'); ?>Buat Pengaduan</a>
</div>
<?php
require "../includes/daftar.php";
require "../includes/footer.php";
