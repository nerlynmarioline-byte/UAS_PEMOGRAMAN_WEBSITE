<?php
require_once "../includes/functions.php";
requireRole("admin");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    $nama = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (($_POST['aksi'] ?? '') === 'hapus') {
        if (row("SELECT id FROM complaints WHERE category_id = ? LIMIT 1", [$id])) {
            setFlash("Kategori masih dipakai pengaduan.", "error");
        } else {
            query("DELETE FROM categories WHERE id = ?", [$id]);
            setFlash("Kategori dihapus.");
        }
    } elseif ($nama === '' || mb_strlen($nama) > 100) {
        setFlash("Nama kategori wajib diisi, maksimal 100 karakter.", "error");
    } elseif ($id) {
        query("UPDATE categories SET nama_kategori = ?, deskripsi = ? WHERE id = ?", [$nama, $deskripsi, $id]);
        setFlash("Kategori diperbarui.");
    } else {
        query("INSERT INTO categories (nama_kategori, deskripsi) VALUES (?, ?)", [$nama, $deskripsi]);
        setFlash("Kategori ditambahkan.");
    }
    redirect("kategori.php");
}

$edit = row("SELECT * FROM categories WHERE id = ?", [(int) ($_GET['edit'] ?? 0)]);
$kategori = rows("SELECT * FROM categories ORDER BY nama_kategori");
$title = "Kategori";
require "../includes/header.php";
?>
<div class="page-head">
    <div><h1>Kategori</h1><p>Atur jenis pengaduan yang bisa dipilih mahasiswa.</p></div>
</div>
<div class="card">
    <h2><?= $edit ? 'Edit' : 'Tambah'; ?> Kategori</h2>
    <form method="POST" class="form-grid">
        <?= csrfField(); ?>
        <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0); ?>">
        <div class="field">
        <label for="nama_kategori">Nama kategori</label>
        <input id="nama_kategori" type="text" name="nama_kategori" maxlength="100" value="<?= e($edit['nama_kategori'] ?? ''); ?>" required>
        </div>
        <div class="field">
        <label for="deskripsi">Deskripsi</label>
        <input id="deskripsi" type="text" name="deskripsi" value="<?= e($edit['deskripsi'] ?? ''); ?>">
        </div>
        <div class="form-actions full"><button class="btn">Simpan</button><?php if ($edit): ?><a class="btn ghost" href="kategori.php">Batal</a><?php endif; ?></div>
    </form>
</div>
<div class="card flush">
    <div class="card-head"><h2>Daftar kategori</h2><small><?= count($kategori); ?> kategori</small></div>
    <div class="table-wrap">
    <table class="responsive">
        <thead><tr><th>Nama</th><th>Deskripsi</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($kategori as $k): ?>
            <tr>
                <td data-label="Nama"><b><?= e($k['nama_kategori']); ?></b></td>
                <td data-label="Deskripsi"><?= e($k['deskripsi']); ?></td>
                <td>
                    <div class="row-actions">
                    <a class="btn small ghost" href="kategori.php?edit=<?= $k['id']; ?>">Edit</a>
                    <form method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                        <?= csrfField(); ?>
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= $k['id']; ?>">
                        <button class="btn small danger">Hapus</button>
                    </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require "../includes/footer.php";
