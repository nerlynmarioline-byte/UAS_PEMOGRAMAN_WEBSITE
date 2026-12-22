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
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($email === "" || $password === "") {
        $error = "Email dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, nama, nim, email, password, role FROM users WHERE email = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['nim'] = $user['nim'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === "admin") {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../pages/dashboard.php");
            }
            exit;
        }

        $error = "Email atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengguna</title>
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
        <h1>Selamat datang</h1>
        <p class="subtitle">Masuk ke Sistem Pengaduan dan Layanan Mahasiswa.</p>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert success">Pendaftaran berhasil. Silakan login.</div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="alert error"><?= e($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <?= csrfField(); ?>
            <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            </div>

            <button type="submit" class="btn block">Login</button>
        </form>

        <p class="auth-footer">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </div>
    </main>
</div>
</body>
</html>
