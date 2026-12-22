<?php
require_once "../includes/functions.php";
requireRole("mahasiswa");

// id terisi = edit. Hanya milik sendiri dan masih Pending
$id = (int) ($_GET['id'] ?? 0);
$lama = null;
if ($id) {
    $lama = row("SELECT * FROM complaints WHERE id = ? AND user_id = ? AND status = 'Pending'", [$id, $_SESSION['user_id']]);
    if (!$lama) notFound();
}

$kategori = rows("SELECT * FROM categories ORDER BY nama_kategori");
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $kat = (int) ($_POST['category_id'] ?? 0);

    if ($judul === '' || $deskripsi === '' || !row("SELECT id FROM categories WHERE id = ?", [$kat])) {
        $error = "Judul, kategori, dan deskripsi wajib diisi.";
    } elseif (mb_strlen($judul) > 150) {
        $error = "Judul maksimal 150 karakter.";
    } else {
        list($foto, $error) = uploadFoto($_FILES['foto'] ?? null);
        if ($error === '') {
            if ($lama) {
                query("UPDATE complaints SET category_id = ?, judul = ?, deskripsi = ?, foto_bukti = ? WHERE id = ? AND status = 'Pending'",
                    [$kat, $judul, $deskripsi, $foto ?: $lama['foto_bukti'], $id]);
                if ($foto) hapusFoto($lama['foto_bukti']);
            } else {
                query("INSERT INTO complaints (user_id, category_id, judul, deskripsi, foto_bukti) VALUES (?, ?, ?, ?, ?)",
                    [$_SESSION['user_id'], $kat, $judul, $deskripsi, $foto]);
            }
            setFlash("Pengaduan berhasil disimpan.");
            redirect("dashboard.php");
        }
    }
}

$val = function ($key) use ($lama) {
    return $_POST[$key] ?? ($lama[$key] ?? '');
};
$title = $lama ? "Edit Pengaduan" : "Buat Pengaduan";
require "../includes/header.php";
?>
<div class="page-head narrow">
    <div><h1><?= e($title); ?></h1><p>Jelaskan masalahnya dengan lengkap agar mudah ditindaklanjuti.</p></div>
</div>
<div class="card narrow">
    <?php if ($error !== ""): ?><div class="alert error"><?= e($error); ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="form-grid">
        <?= csrfField(); ?>
        <div class="field full">
        <label for="judul">Judul</label>
        <input id="judul" type="text" name="judul" maxlength="150" value="<?= e($val('judul')); ?>" required>
        </div>

        <div class="field full">
        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id']; ?>" <?= $val('category_id') == $k['id'] ? 'selected' : ''; ?>><?= e($k['nama_kategori']); ?></option>
            <?php endforeach; ?>
        </select>
        </div>

        <div class="field full">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="6" required><?= e($val('deskripsi')); ?></textarea>
        </div>

        <div class="field full">
        <label for="foto">Foto bukti (opsional, JPG atau PNG, maksimal 2 MB)</label>
        <input id="foto" type="file" name="foto" accept="image/jpeg,image/png">
        </div>

        <div class="form-actions full">
            <button class="btn">Simpan</button>
            <a class="btn ghost" href="dashboard.php">Batal</a>
        </div>
    </form>
</div>
<?php require "../includes/footer.php";
