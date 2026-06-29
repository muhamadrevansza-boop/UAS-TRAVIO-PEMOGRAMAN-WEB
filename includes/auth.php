<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../koneksi.php';

// Restore session dari cookie "Remember Me" jika session hilang
if (!isset($_SESSION['username'])) {
    if (isset($_COOKIE['username']) && isset($_COOKIE['remember'])) {
        $user_esc = mysqli_real_escape_string($conn, $_COOKIE['username']);
        $q = "SELECT id, username, nama_lengkap, role FROM users WHERE username = '$user_esc' LIMIT 1";
        $r = mysqli_query($conn, $q);
        if ($r && mysqli_num_rows($r) === 1) {
            $row = mysqli_fetch_assoc($r);
            $_SESSION['user_id']      = $row['id'];
            $_SESSION['username']     = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['role']         = $row['role'];
        }
    }
}

// Jika tidak ada session valid → redirect ke login
if (!isset($_SESSION['username']) || !isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header('Location: ../login.php');
    exit;
}

// Helper: pastikan hanya admin yang bisa akses
function requireAdmin() {
    if (($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: ../index.php');
        exit;
    }
}

// Helper: pastikan hanya user biasa yang bisa akses
function requireUser() {
    if (($_SESSION['role'] ?? '') !== 'user') {
        header('Location: ../pages/dashboard.php');
        exit;
    }
}
