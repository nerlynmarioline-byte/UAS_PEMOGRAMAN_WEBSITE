<?php
require_once "../includes/functions.php";
requireRole("admin");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $id = (int) ($_POST['id'] ?? 0);

    if (($_POST['aksi'] ?? '') === 'hapus') {
        if ($id === (int) $_SESSION['user_id']) {
            setFlash("Anda tidak bisa menghapus akun sendiri.", "error");
        } elseif (row("SELECT r.id FROM responses r JOIN complaints c ON c.id = r.complaint_id WHERE r.admin_id = ? AND c.user_id <> ? LIMIT 1", [$id, $id])) {
            setFlash("Akun ini sudah memberi tanggapan, jadi tidak bisa dihapus.", "error");
        } else {
            $foto = rows("SELECT foto_bukti FROM complaints WHERE user_id = ?", [$id]);
            query("DELETE FROM complaints WHERE user_id = ?", [$id]);
            query("DELETE FROM users WHERE id = ?", [$id]);
            foreach ($foto as $f) hapusFoto($f['foto_bukti']);
            setFlash("Akun beserta pengaduannya dihapus.");
        }
        redirect("akun.php");
    }

    $nama = trim($_POST['nama'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'mahasiswa';
    if ($id === (int) $_SESSION['user_id']) $role = 'admin';

    $error = cekAkun($id, $nama, $nim, $email, $role);
    if ($error === "" && (!$id || $password !== '') && strlen($password) < 8) {
        $error = "Password minimal 8 karakter.";
    }

    if ($error === "") {
        $nimDb = $nim === '' ? null : $nim;
        if ($id) {
            query("UPDATE users SET nama = ?, nim = ?, email = ?, role = ? WHERE id = ?", [$nama, $nimDb, $email, $role, $id]);
            if ($password !== '') {
                query("UPDATE users SET password = ? WHERE id = ?", [password_hash($password, PASSWORD_DEFAULT), $id]);
            }
            setFlash("Akun diperbarui.");
        } else {
            query("INSERT INTO users (nama, nim, email, password, role) VALUES (?, ?, ?, ?, ?)",
                [$nama, $nimDb, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            setFlash("Akun ditambahkan.");
        }
        redirect("akun.php");
    }
}

$edit = row("SELECT * FROM users WHERE id = ?", [(int) ($_POST['id'] ?? $_GET['edit'] ?? 0)]);
$val = function ($key) use ($edit) {
    return $_POST[$key] ?? ($edit[$key] ?? '');
};
$users = rows("SELECT id, nama, nim, email, role FROM users ORDER BY role, nama");
$title = "Kelola Akun";
require "../includes/header.php";
?>
<div class="page-head">
    <div><h1>Kelola Akun</h1><p>Tambah, ubah, atau hapus akun pengguna.</p></div>
</div>
<div class="card">
    <h2><?= $edit ? 'Edit' : 'Tambah'; ?> Akun</h2>
    <?php if ($error !== ""): ?><div class="alert error"><?= e($error); ?></div><?php endif; ?>
    <form method="POST" action="akun.php" class="form-grid">
        <?= csrfField(); ?>
        <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0); ?>">
        <div class="field">
        <label for="nama">Nama lengkap</label>
        <input id="nama" type="text" name="nama" value="<?= e($val('nama')); ?>" required>
        </div>
        <div class="field">
        <label for="nim">NIM (wajib untuk mahasiswa)</label>
        <input id="nim" type="text" name="nim" value="<?= e($val('nim')); ?>">
        </div>
        <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= e($val('email')); ?>" required>
        </div>
        <div class="field">
        <label for="password">Password<?= $edit ? ' (kosongkan jika tidak diubah)' : ''; ?></label>
        <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" <?= $edit ? '' : 'required'; ?>>
        </div>
        <div class="field">
        <label for="role">Role</label>
        <select id="role" name="role">
            <option value="mahasiswa" <?= $val('role') === 'mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option>
            <option value="admin" <?= $val('role') === 'admin' ? 'selected' : ''; ?>>Admin</option>
        </select>
        </div>
        <div class="form-actions full">
            <button class="btn">Simpan</button>
            <?php if ($edit): ?><a class="btn ghost" href="akun.php">Batal</a><?php endif; ?>
        </div>
    </form>
</div>
<div class="card flush">
    <div class="card-head"><h2>Daftar akun</h2><small><?= count($users); ?> akun</small></div>
    <div class="table-wrap">
    <table class="responsive">
        <thead><tr><th>Nama</th><th>NIM</th><th>Email</th><th>Role</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td data-label="Nama"><b><?= e($u['nama']); ?></b></td>
                <td data-label="NIM"><?= e($u['nim'] ?? '-'); ?></td>
                <td data-label="Email"><?= e($u['email']); ?></td>
                <td data-label="Role"><span class="badge plain"><?= e(ucfirst($u['role'])); ?></span></td>
                <td>
                    <div class="row-actions">
                    <a class="btn small ghost" href="akun.php?edit=<?= $u['id']; ?>">Edit</a>
                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <form method="POST" onsubmit="return confirm('Hapus akun ini beserta semua pengaduannya?')">
                            <?= csrfField(); ?>
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= $u['id']; ?>">
                            <button class="btn small danger">Hapus</button>
                        </form>
                    <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require "../includes/footer.php";
