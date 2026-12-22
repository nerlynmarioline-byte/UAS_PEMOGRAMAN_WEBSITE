<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../config/koneksi.php";

// Samakan sesi dengan database, agar perubahan akun langsung berlaku
if (isLogin()) {
    $stmt = mysqli_prepare($conn, "SELECT nama, nim, email, role FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $akunAktif = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($akunAktif) {
        $_SESSION = array_merge($_SESSION, $akunAktif);
    } else {
        $_SESSION = [];
    }
}

const STATUS_LIST = ['Pending', 'Diproses', 'Selesai'];

// Jalankan query dengan prepared statement
function query($sql, $params = []) {
    global $conn;
    $stmt = mysqli_prepare($conn, $sql);
    if ($params) {
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

function rows($sql, $params = []) {
    return mysqli_fetch_all(mysqli_stmt_get_result(query($sql, $params)), MYSQLI_ASSOC);
}

function row($sql, $params = []) {
    $data = rows($sql, $params);
    return $data[0] ?? null;
}

function statusBadge($status) {
    return '<span class="badge ' . strtolower(e($status)) . '">' . e($status) . '</span>';
}

function notFound() {
    http_response_code(404);
    exit("Data tidak ditemukan.");
}

// Hasil: [nama file atau null, pesan error]
function uploadFoto($file) {
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, ''];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        return [null, 'Upload gagal. Ukuran foto maksimal 2 MB.'];
    }
    $info = @getimagesize($file['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$info['mime'] ?? ''] ?? null;
    if (!$ext) {
        return [null, 'Foto harus berformat JPG atau PNG.'];
    }
    $nama = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../assets/uploads/' . $nama)) {
        return [null, 'Foto gagal disimpan.'];
    }
    return [$nama, ''];
}

function hapusFoto($nama) {
    if ($nama) {
        @unlink(__DIR__ . '/../assets/uploads/' . basename($nama));
    }
}

// Daftar pengaduan dengan pencarian dan filter. $userId null = semua (admin)
function cariPengaduan($userId = null) {
    $sql = "SELECT c.*, k.nama_kategori, u.nama, u.nim FROM complaints c
            JOIN categories k ON k.id = c.category_id
            JOIN users u ON u.id = c.user_id WHERE 1=1";
    $params = [];
    if ($userId !== null) {
        $sql .= " AND c.user_id = ?";
        $params[] = $userId;
    }
    $q = trim((string) ($_GET['q'] ?? ''));
    if ($q !== '') {
        $sql .= " AND (c.judul LIKE ? OR c.deskripsi LIKE ? OR u.nama LIKE ? OR u.nim LIKE ?)";
        array_push($params, "%$q%", "%$q%", "%$q%", "%$q%");
    }
    if (in_array($_GET['status'] ?? '', STATUS_LIST, true)) {
        $sql .= " AND c.status = ?";
        $params[] = $_GET['status'];
    }
    if (!empty($_GET['kategori'])) {
        $sql .= " AND c.category_id = ?";
        $params[] = (int) $_GET['kategori'];
    }
    return rows($sql . " ORDER BY c.created_at DESC, c.id DESC", $params);
}

function statistik($userId = null) {
    $hasil = array_fill_keys(STATUS_LIST, 0);
    $where = $userId !== null ? "WHERE user_id = ?" : "";
    foreach (rows("SELECT status, COUNT(*) AS n FROM complaints $where GROUP BY status", $userId !== null ? [$userId] : []) as $r) {
        $hasil[$r['status']] = (int) $r['n'];
    }
    return $hasil;
}

// Validasi data akun. $id = 0 untuk akun baru
function cekAkun($id, $nama, $nim, $email, $role) {
    if ($nama === '' || mb_strlen($nama) > 100) return "Nama wajib diisi, maksimal 100 karakter.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) return "Format email tidak valid.";
    if (mb_strlen($nim) > 30) return "NIM maksimal 30 karakter.";
    if ($role === 'mahasiswa' && $nim === '') return "NIM wajib diisi untuk mahasiswa.";
    if (row("SELECT id FROM users WHERE id <> ? AND (email = ? OR (nim IS NOT NULL AND nim = ?))", [$id, $email, $nim])) {
        return "Email atau NIM sudah dipakai akun lain.";
    }
    return "";
}
