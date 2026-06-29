<?php
session_start();
require_once 'koneksi.php';

// Restore session dari cookie "Remember Me"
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

// Jika tidak ada session → ke login
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Redirect berdasarkan role
if ($_SESSION['role'] === 'admin') {
    header('Location: pages/dashboard.php');
} else {
    header('Location: pages/user_dashboard.php');
}
exit;
