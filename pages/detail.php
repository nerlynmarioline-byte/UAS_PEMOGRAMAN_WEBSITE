<?php
require_once "../includes/functions.php";
requireRole("mahasiswa");

$id = (int) ($_GET['id'] ?? 0);
$c = row("SELECT c.*, k.nama_kategori, u.nama, u.nim FROM complaints c
          JOIN categories k ON k.id = c.category_id JOIN users u ON u.id = c.user_id
          WHERE c.id = ? AND c.user_id = ?", [$id, $_SESSION['user_id']]);
if (!$c) notFound();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    if (($_POST['aksi'] ?? '') !== 'hapus') {
        $status = $_POST['status'] ?? '';
        $isi = trim($_POST['tanggapan'] ?? '');
        if (in_array($status, ['Diproses', 'Selesai'], true)) {
            query("UPDATE complaints SET status = ? WHERE id = ? AND user_id = ?", [$status, $id, $_SESSION['user_id']]);
        }
        if ($isi !== '') {
            query("INSERT INTO responses (complaint_id, admin_id, tanggapan) VALUES (?, ?, ?)", [$id, $_SESSION['user_id'], $isi]);
        }
        setFlash("Perubahan disimpan.");
        redirect("detail.php?id=" . $id);
    }
    if ($c['status'] === 'Pending') {
        query("DELETE FROM complaints WHERE id = ? AND status = 'Pending'", [$id]);
        hapusFoto($c['foto_bukti']);
        setFlash("Pengaduan dihapus.");
    }
    redirect("dashboard.php");
}

$tanggapan = rows("SELECT r.*, u.nama FROM responses r JOIN users u ON u.id = r.admin_id WHERE r.complaint_id = ? ORDER BY r.id", [$id]);
$title = "Detail Pengaduan";
require "../includes/header.php";
require "../includes/isi_detail.php";
?>
<div class="card">
    <h2>Tindak Lanjut</h2>
    <form method="POST">
        <?= csrfField(); ?>
        <div class="field">
        <label for="tanggapan">Tanggapan selanjutnya (opsional)</label>
        <textarea id="tanggapan" name="tanggapan" rows="4"></textarea>
        </div>
        <div class="stack">
        <button class="btn" name="status" value="Diproses">Masih Dalam Proses</button>
        <button class="btn success" name="status" value="Selesai">Selesai</button>
        <button class="btn ghost" name="status" value="">Kirim Tanggapan Saja</button>
        </div>
    </form>
</div>
<?php if ($c['status'] === 'Pending'): ?>
    <div class="form-actions">
        <a class="btn ghost" href="buat.php?id=<?= $id; ?>">Edit</a>
        <form method="POST" onsubmit="return confirm('Hapus pengaduan ini?')">
            <?= csrfField(); ?>
            <input type="hidden" name="aksi" value="hapus">
            <button class="btn danger">Hapus</button>
        </form>
    </div>
<?php endif; ?>
</aside>
</div>
<?php require "../includes/footer.php";
