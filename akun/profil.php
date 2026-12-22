<?php
require_once "../includes/functions.php";
requireLogin();

$id = $_SESSION['user_id'];
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $baru = $_POST['password_baru'] ?? '';
    $user = row("SELECT password FROM users WHERE id = ?", [$id]);

    if (!password_verify($_POST['password_lama'] ?? '', $user['password'])) {
        $error = "Password saat ini salah.";
    } elseif ($baru !== '' && strlen($baru) < 8) {
        $error = "Password baru minimal 8 karakter.";
    } else {
        $error = cekAkun($id, $nama, $nim, $email, $_SESSION['role']);
    }

    if ($error === "") {
        query("UPDATE users SET nama = ?, nim = ?, email = ? WHERE id = ?", [$nama, $nim === '' ? null : $nim, $email, $id]);
        if ($baru !== '') {
            query("UPDATE users SET password = ? WHERE id = ?", [password_hash($baru, PASSWORD_DEFAULT), $id]);
        }
        setFlash("Profil berhasil diperbarui.");
        redirect("profil.php");
    }
}

$title = "Pengaturan Akun";
require "../includes/header.php";
?>
<div class="page-head narrow">
    <div><h1>Pengaturan Akun</h1><p>Perbarui data diri dan password.</p></div>
</div>
<div class="card narrow">
    <?php if ($error !== ""): ?><div class="alert error"><?= e($error); ?></div><?php endif; ?>
    <form method="POST" class="form-grid">
        <?= csrfField(); ?>
        <div class="field full">
        <label for="nama">Nama lengkap</label>
        <input id="nama" type="text" name="nama" value="<?= e($_POST['nama'] ?? $_SESSION['nama']); ?>" required>
        </div>
        <div class="field">
        <label for="nim">NIM</label>
        <input id="nim" type="text" name="nim" value="<?= e($_POST['nim'] ?? $_SESSION['nim']); ?>">
        </div>
        <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= e($_POST['email'] ?? $_SESSION['email']); ?>" required>
        </div>
        <div class="field">
        <label for="password_baru">Password baru (kosongkan jika tidak diubah)</label>
        <input id="password_baru" type="password" name="password_baru" minlength="8" autocomplete="new-password">
        </div>
        <div class="field">
        <label for="password_lama">Password saat ini</label>
        <input id="password_lama" type="password" name="password_lama" required autocomplete="current-password">
        </div>
        <div class="form-actions full"><button class="btn">Simpan Perubahan</button></div>
    </form>
</div>
<?php require "../includes/footer.php";
