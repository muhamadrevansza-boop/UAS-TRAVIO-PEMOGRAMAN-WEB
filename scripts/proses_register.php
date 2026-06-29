<?php
// Halaman publik — tidak pakai auth.php (user belum login)
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../koneksi.php';

// Tolak jika sudah login
if (isset($_SESSION['username'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Anda sudah login.']);
    exit;
}

$nama    = trim($_POST['nama_lengkap']    ?? '');
$uname   = trim($_POST['username']        ?? '');
$email   = trim($_POST['email']           ?? '');
$pass    = $_POST['password']             ?? '';
$confirm = $_POST['confirm_password']     ?? '';

// ── Validasi server-side ───────────────────────────────────────────────────────
if ($nama === '' || $uname === '' || $email === '' || $pass === '' || $confirm === '') {
    echo json_encode(['status' => 'error', 'message' => 'Semua field wajib diisi.']);
    exit;
}
if (mb_strlen($nama) < 3) {
    echo json_encode(['status' => 'error', 'field' => 'nama', 'message' => 'Nama minimal 3 karakter.']);
    exit;
}
if (mb_strlen($uname) < 4) {
    echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username minimal 4 karakter.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'field' => 'email', 'message' => 'Format email tidak valid.']);
    exit;
}
if (mb_strlen($pass) < 6) {
    echo json_encode(['status' => 'error', 'field' => 'password', 'message' => 'Password minimal 6 karakter.']);
    exit;
}
if ($pass !== $confirm) {
    echo json_encode(['status' => 'error', 'field' => 'confirm', 'message' => 'Konfirmasi password tidak cocok.']);
    exit;
}

// ── Cek duplikat username ──────────────────────────────────────────────────────
$u_esc = mysqli_real_escape_string($conn, $uname);
$chk   = mysqli_query($conn, "SELECT id FROM users WHERE username = '$u_esc' LIMIT 1");
if ($chk && mysqli_num_rows($chk) > 0) {
    echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username sudah digunakan.']);
    exit;
}

// ── Cek duplikat email ─────────────────────────────────────────────────────────
$e_esc = mysqli_real_escape_string($conn, $email);
$chk   = mysqli_query($conn, "SELECT id FROM users WHERE email = '$e_esc' LIMIT 1");
if ($chk && mysqli_num_rows($chk) > 0) {
    echo json_encode(['status' => 'error', 'field' => 'email', 'message' => 'Email sudah terdaftar.']);
    exit;
}

// ── Hash password — bcrypt (konsisten dengan password_verify di proseslogin.php) ─
$hashed = password_hash($pass, PASSWORD_BCRYPT);
$n_esc  = mysqli_real_escape_string($conn, $nama);
$h_esc  = mysqli_real_escape_string($conn, $hashed);

// ── INSERT users (role otomatis 'user', tidak bisa pilih admin) ────────────────
$ins = mysqli_query($conn,
    "INSERT INTO users (username, password, nama_lengkap, email, foto_profil, role, created_at, updated_at)
     VALUES ('$u_esc', '$h_esc', '$n_esc', '$e_esc', 'avatar5.png', 'user', NOW(), NOW())"
);

if (!$ins) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data. Silakan coba lagi.']);
    exit;
}

$new_id = mysqli_insert_id($conn);

// ── INSERT profil kosong ke user_profiles ─────────────────────────────────────
mysqli_query($conn,
    "INSERT INTO user_profiles (user_id, negara, updated_at)
     VALUES ($new_id, 'Indonesia', NOW())"
);

echo json_encode(['status' => 'success', 'message' => 'Registrasi berhasil.']);
