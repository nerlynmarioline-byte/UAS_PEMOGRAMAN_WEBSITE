# SISTEM INFORMASI PENGADUAN DAN LAYANAN MAHASISWA

Sistem Informasi Pengaduan dan Layanan Mahasiswa merupakan aplikasi berbasis web yang dikembangkan untuk memudahkan mahasiswa dalam menyampaikan pengaduan terkait permasalahan atau fasilitas kampus. Aplikasi ini dibangun menggunakan PHP Native, MySQL, HTML5, CSS3, dan JavaScript.

## 1. Teknologi yang Digunakan

- **PHP Native** – Bahasa pemrograman untuk mengembangkan sistem.
- **MySQL** – Database untuk menyimpan data pengguna, kategori, dan pengaduan.
- **HTML5** – Membuat struktur halaman website.
- **CSS3** – Mengatur tampilan dan desain antarmuka.
- **JavaScript** – Mendukung interaksi pada halaman website.
- **Laragon** – Web server lokal untuk menjalankan aplikasi.
- **Visual Studio Code** – Editor untuk mengembangkan project.

## 2. Struktur Folder Project

Berikut merupakan struktur direktori pada project Sistem Informasi Pengaduan dan Layanan Mahasiswa:

```text
PROYEKUASWEB_PENGADUANMAHASISWA/
│
├── admin/
│   └── Berisi halaman dan proses pengelolaan sistem oleh admin.
│
├── akun/
│   └── Berisi halaman yang berkaitan dengan pengaturan akun pengguna.
│
├── assets/
│   └── Berisi file pendukung tampilan website,
│       seperti CSS, JavaScript, gambar, dan aset lainnya.
│
├── auth/
│   └── Berisi proses autentikasi pengguna,
│       seperti login, registrasi, dan logout.
│
├── config/
│   └── Berisi konfigurasi koneksi database
│       dan pengaturan sistem.
│
├── includes/
│   └── Berisi komponen atau file pendukung
│       yang digunakan bersama pada beberapa halaman.
│
├── pages/
│   └── Berisi halaman utama yang digunakan
│       oleh mahasiswa dalam mengakses layanan pengaduan.
│
├── .gitignore
│   └── Mengatur file dan folder yang tidak
│       disertakan dalam proses Git.
│
├── buat_admin.php
│   └── File bantuan untuk membuat akun administrator
│       apabila diperlukan pada instalasi awal.
│
├── database.sql
│   └── File SQL untuk membuat struktur database
│       dan tabel yang dibutuhkan aplikasi.
│
├── index.php
│   └── Halaman awal aplikasi ketika website diakses.
│
└── README.md
    └── Dokumentasi project yang berisi informasi,
        struktur folder, instalasi, dan fitur aplikasi.
```

### Penjelasan Struktur Folder

1. **admin/**: Digunakan untuk menyimpan halaman dan proses yang berkaitan dengan pengelolaan pengaduan oleh administrator.
2. **akun/**: Digunakan untuk menyimpan halaman pengaturan akun pengguna.
3. **assets/**: Menyimpan seluruh kebutuhan pendukung tampilan website, seperti stylesheet, script, dan gambar.
4. **auth/**: Mengelola proses autentikasi, termasuk login dan registrasi pengguna.
5. **config/**: Menyimpan konfigurasi aplikasi, terutama pengaturan koneksi ke database MySQL.
6. **includes/**: Menyimpan komponen pendukung yang dapat digunakan kembali oleh halaman website.
7. **pages/**: Menyimpan halaman yang digunakan mahasiswa untuk mengakses fitur pengaduan.

## 3. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- Laragon.
- Apache Web Server.
- MySQL.
- PHP versi 7.4 atau lebih baru (disarankan PHP 8.x).
- Visual Studio Code atau editor kode lainnya.
- Browser seperti Google Chrome atau Microsoft Edge.

## 4. Instalasi dan Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi secara lokal:

1. Letakkan folder `PROYEKUASWEB_PENGADUANMAHASISWA` di dalam direktori `D:\laragon\www\`.
2. Jalankan aplikasi Laragon.
3. Klik tombol **Start All** untuk mengaktifkan Apache dan MySQL.
4. Buka phpMyAdmin atau HeidiSQL.
5. Buat database sesuai nama database yang digunakan dalam konfigurasi aplikasi.
6. Import file `database.sql` ke dalam database tersebut.
7. Buka file `config/koneksi.php` untuk memeriksa konfigurasi koneksi database.
8. Sesuaikan host, username, password, dan nama database dengan konfigurasi MySQL lokal.
9. Buka browser dan akses alamat berikut:

```text
http://localhost/PROYEKUASWEB_PENGADUANMAHASISWA/
```

10. Setelah halaman utama tampil, pengguna dapat melanjutkan proses registrasi dan login sesuai hak aksesnya.

## 5. Pembuatan Akun Administrator

Apabila akun administrator belum tersedia, akun dapat dibuat menggunakan file bantuan `buat_admin.php` yang berada di direktori utama project.

Langkah-langkah:

1. Pastikan konfigurasi database sudah benar.
2. Jalankan file `buat_admin.php` melalui browser.
3. Periksa pesan yang ditampilkan untuk memastikan akun berhasil dibuat.
4. Setelah akun administrator berhasil dibuat, hapus file bantuan tersebut demi keamanan aplikasi.

Contoh akun administrator untuk pengujian lokal:

- Email: `admin@kampus.ac.id`
- Password: `Admin12345`

**Catatan:** Ganti password bawaan sebelum penggunaan sebenarnya dan jangan membagikan kredensial administrator kepada pihak yang tidak berwenang.

## 6. Fitur Aplikasi

### A. Fitur Mahasiswa

- Registrasi dan login akun mahasiswa.
- Melihat dashboard mahasiswa.
- Membuat pengaduan baru.
- Melihat daftar pengaduan yang telah dikirim.
- Mencari pengaduan.
- Mengedit pengaduan selama status masih Pending.
- Menghapus pengaduan selama status masih Pending.
- Mengunggah foto pendukung pengaduan dengan format JPG/PNG maksimal 2 MB.
- Melihat perkembangan status pengaduan.

### B. Fitur Administrator

- Login sebagai administrator.
- Melihat dashboard dan statistik pengaduan.
- Melihat seluruh pengaduan mahasiswa.
- Mencari dan memfilter pengaduan.
- Mengubah status pengaduan.
- Memberikan tanggapan terhadap pengaduan.
- Menghapus pengaduan.
- Mengelola kategori pengaduan.

## 7. Keamanan Sistem

Aplikasi menerapkan beberapa mekanisme keamanan, antara lain:

- Prepared Statement untuk membantu mencegah SQL Injection.
- Escape Output untuk mengurangi risiko Cross-Site Scripting (XSS).
- Token CSRF untuk membantu melindungi proses pengiriman formulir.
- Validasi file upload berdasarkan format dan ukuran file.
- Password disimpan menggunakan mekanisme hashing.

## 8. Penutup

Sistem Informasi Pengaduan dan Layanan Mahasiswa diharapkan dapat membantu meningkatkan efektivitas penyampaian pengaduan serta mempermudah administrator dalam mengelola dan menindaklanjuti permasalahan yang disampaikan oleh mahasiswa.