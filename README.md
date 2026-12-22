<<<<<<< HEAD
# Sistem Informasi Pengaduan dan Layanan Mahasiswa

Starter project UAS menggunakan PHP Native, MySQL, HTML5, dan CSS3.

## Persyaratan
- Laragon
- Apache
- MySQL
- PHP 7.4 atau lebih baru (disarankan PHP 8.x)
- Visual Studio Code

## Instalasi di Laragon
1. Ekstrak folder `pengaduan-mahasiswa` ke `D:\laragon\www\`.
2. Jalankan Laragon, lalu klik **Start All**.
3. Buka phpMyAdmin atau HeidiSQL.
4. Import file `database.sql`.
5. Periksa konfigurasi database pada `config/koneksi.php`.
   Pengaturan default Laragon biasanya: host `localhost`, user `root`, password kosong.
6. Buka `http://localhost/pengaduan-mahasiswa/auth/register.php`.
7. Daftarkan akun mahasiswa.
8. Login melalui `http://localhost/pengaduan-mahasiswa/auth/login.php`.

## Membuat akun admin
1. Buat sementara file `buat_admin.php` di folder utama.
2. Isi dengan kode berikut:

```php
<?php
require_once "config/koneksi.php";

$nama = "Administrator";
$nim = NULL;
$email = "admin@kampus.ac.id";
$password = "Admin12345";
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    echo "Akun admin sudah tersedia.";
} else {
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (nama, nim, email, password, role)
         VALUES (?, ?, ?, ?, 'admin')"
    );
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $nim, $email, $hash);
    echo mysqli_stmt_execute($stmt)
        ? "Akun admin berhasil dibuat."
        : "Gagal membuat akun admin.";
}
```

3. Buka `http://localhost/pengaduan-mahasiswa/buat_admin.php`.
4. Setelah berhasil, segera hapus file `buat_admin.php`.

Akun demo lokal:
- Email: `admin@kampus.ac.id`
- Password: `Admin12345`

Ganti password demo sebelum penggunaan nyata.

## Fitur
- Mahasiswa: buat, lihat, cari, edit, dan hapus pengaduan (edit dan hapus saat status Pending). Upload foto JPG/PNG maksimal 2 MB.
- Admin: statistik, cari dan filter, ubah status, beri tanggapan, hapus pengaduan, kelola kategori.
- Keamanan: prepared statement, escape output, token CSRF, validasi upload.
=======
# UAS_PEMOGRAMAN_WEBSITE
PROYEK UAS WEBSITE
>>>>>>> 9004f090201025e70c1ead09b7244527aef19bd2
