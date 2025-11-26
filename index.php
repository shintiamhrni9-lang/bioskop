<?php
// session_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// kalau belum login → tetap ke halaman login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// kalau sudah login → cek role
if ($_SESSION['role'] === 'admin') {
    header("Location: v_tampil_data_user.php");
    exit;
} elseif ($_SESSION['role'] === 'user') {
    header("Location: home_user.php");
    exit;
} else {
    // fallback kalau role gak dikenali
    header("Location: login.php");
    exit;
}
?>