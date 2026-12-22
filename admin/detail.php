<?php
require_once "../includes/functions.php";
requireRole("admin");

$id = (int) ($_GET['id'] ?? 0);
$c = row("SELECT c.*, k.nama_kategori, u.nama, u.nim FROM complaints c
          JOIN categories k ON k.id = c.category_id JOIN users u ON u.id = c.user_id
          WHERE c.id = ?", [$id]);
if (!$c) notFound();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    if (($_POST['aksi'] ?? '') === 'hapus') {
        query("DELETE FROM complaints WHERE id = ?", [$id]);
        hapusFoto($c['foto_bukti']);
        setFlash("Pengaduan dihapus.");
        redirect("dashboard.php");
    }
    $status = $_POST['status'] ?? '';
    $isi = trim($_POST['tanggapan'] ?? '');
    if (in_array($status, STATUS_LIST, true)) {
        query("UPDATE complaints SET status = ? WHERE id = ?", [$status, $id]);
        if ($isi !== '') {
            query("INSERT INTO responses (complaint_id, admin_id, tanggapan) VALUES (?, ?, ?)", [$id, $_SESSION['user_id'], $isi]);
        }
        setFlash("Perubahan disimpan.");
    }
    redirect("detail.php?id=" . $id);
}

$tanggapan = rows("SELECT r.*, u.nama FROM responses r JOIN users u ON u.id = r.admin_id WHERE r.complaint_id = ? ORDER BY r.id", [$id]);
$title = "Detail Pengaduan";
require "../includes/header.php";
require "../includes/isi_detail.php";
?>
<div class="card">
    <h2>Proses Pengaduan</h2>
    <form method="POST">
        <?= csrfField(); ?>
        <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
            <?php foreach (STATUS_LIST as $s): ?>
                <option <?= $c['status'] === $s ? 'selected' : ''; ?>><?= $s; ?></option>
            <?php endforeach; ?>
        </select>
        </div>
        <div class="field">
        <label for="tanggapan">Tanggapan (opsional)</label>
        <textarea id="tanggapan" name="tanggapan" rows="4"></textarea>
        </div>
        <button class="btn block">Simpan</button>
    </form>
</div>
<form method="POST" onsubmit="return confirm('Hapus pengaduan ini?')">
    <?= csrfField(); ?>
    <input type="hidden" name="aksi" value="hapus">
    <button class="btn danger block">Hapus Pengaduan</button>
</form>
</aside>
</div>
<?php require "../includes/footer.php";
