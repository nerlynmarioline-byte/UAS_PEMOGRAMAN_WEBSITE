<?php
require_once "../includes/functions.php";
requireRole("admin");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $status = $_POST['status'] ?? '';
    if (in_array($status, ['Diproses', 'Selesai'], true)) {
        query("UPDATE complaints SET status = ? WHERE id = ?", [$status, (int) ($_POST['id'] ?? 0)]);
        setFlash("Status diubah menjadi " . $status . ".");
    }
    redirect("dashboard.php");
}

$stat = statistik();
$daftar = cariPengaduan();
$kategori = rows("SELECT * FROM categories ORDER BY nama_kategori");

$title = "Dashboard Administrator";
require "../includes/header.php";
?>
<div class="page-head">
    <div><h1>Kelola Pengaduan</h1><p>Tinjau, proses, dan tanggapi laporan mahasiswa.</p></div>
</div>
<?php
require "../includes/daftar.php";
require "../includes/footer.php";
