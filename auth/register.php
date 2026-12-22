<?php
require_once "../config/koneksi.php";
require_once "../config/auth.php";

if (isLogin()) {
    header("Location: ../index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    checkCsrf();
    $nama = trim($_POST['nama'] ?? "");
    $nim = trim($_POST['nim'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $konfirmasi = $_POST['konfirmasi'] ?? "";

    if ($nama === "" || $nim === "" || $email === "" || $password === "" || $konfirmasi === "") {
        $error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 8) {
        $error = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? OR nim = ?");
        mysqli_stmt_bind_param($stmt, "ss", $email, $nim);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $error = "Email atau NIM sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users (nama, nim, email, password, role) VALUES (?, ?, ?, ?, 'mahasiswa')"
            );
            mysqli_stmt_bind_param($stmt, "ssss", $nama, $nim, $email, $hash);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?registered=1");
                exit;
            }
            $error = "Pendaftaran gagal. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php require_once "../includes/ikon.php"; ?>
<div class="auth">
    <section class="auth-side">
        <div class="brand">
            <span class="logo"><?= ikon('pesan'); ?></span>
            <span><b>PM Pengaduan</b><span>Layanan Mahasiswa</span></span>
        </div>
        <div>
            <h2>Sampaikan keluhanmu, pantau sampai tuntas.</h2>
            <p>Sistem Informasi Pengaduan dan Layanan Mahasiswa.</p>
        </div>
        <ol class="steps">
            <li><div><b>Kirim pengaduan</b><span>Isi judul, kategori, dan foto bukti.</span></div></li>
            <li><div><b>Diproses admin</b><span>Laporan ditinjau dan diberi tanggapan.</span></div></li>
            <li><div><b>Selesai</b><span>Status akhir bisa kamu cek di dashboard.</span></div></li>
        </ol>
    </section>
    <main class="auth-main">
    <div class="auth-box">
        <h1>Buat Akun</h1>
        <p class="subtitle">Daftar untuk menggunakan layanan pengaduan mahasiswa.</p>

        <?php if ($error !== ""): ?>
            <div class="alert error"><?= e($error); ?></div>
        <?php endif; ?>

        <form method="POST" class="form-grid">
            <?= csrfField(); ?>
            <div class="field full">
            <label for="nama">Nama lengkap</label>
            <input id="nama" type="text" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required>
            </div>

            <div class="field">
            <label for="nim">NIM</label>
            <input id="nim" type="text" name="nim" value="<?= e($_POST['nim'] ?? '') ?>" required>
            </div>

            <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" minlength="8" required>
            </div>

            <div class="field">
            <label for="konfirmasi">Konfirmasi password</label>
            <input id="konfirmasi" type="password" name="konfirmasi" minlength="8" required>
            </div>

            <button type="submit" class="btn block full">Daftar sekarang</button>
        </form>

        <p class="auth-footer">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
    </main>
</div>
</body>
</html>
