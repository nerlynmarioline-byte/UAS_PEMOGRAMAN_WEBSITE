<?php
require_once "config/auth.php";

if (!isLogin()) {
    header("Location: auth/login.php");
    exit;
}

if ($_SESSION['role'] === "admin") {
    header("Location: admin/dashboard.php");
    exit;
}

header("Location: pages/dashboard.php");
exit;
