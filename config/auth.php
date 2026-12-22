<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($data) {
    return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
}

function isLogin() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLogin()) {
        header("Location: ../auth/login.php");
        exit;
    }
}

function requireRole($role) {
    requireLogin();

    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        exit("Akses ditolak. Anda tidak memiliki izin.");
    }
}

function csrfToken() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField() {
    return '<input type="hidden" name="csrf" value="' . csrfToken() . '">';
}

function checkCsrf() {
    if (!hash_equals(csrfToken(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit("Permintaan tidak valid. Muat ulang halaman lalu coba lagi. Jika mengunggah foto, pastikan ukurannya maksimal 2 MB.");
    }
}

function setFlash($pesan, $tipe = 'success') {
    $_SESSION['flash'] = [$tipe, $pesan];
}

function redirect($url) {
    header("Location: " . $url);
    exit;
}
