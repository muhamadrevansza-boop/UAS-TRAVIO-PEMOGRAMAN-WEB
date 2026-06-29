<?php
require_once __DIR__ . '/../includes/auth.php';
// Berlaku untuk admin dan user — semua update hanya ke user yang sedang login

$uid = (int)$_SESSION['user_id'];

$nama       = trim($_POST['nama_lengkap'] ?? '');
$email      = trim($_POST['email']        ?? '');
$telepon    = trim($_POST['no_telepon']   ?? '');
$kota       = trim($_POST['kota']         ?? '');
$negara     = trim($_POST['negara']       ?? 'Indonesia');
$tgl_lahir  = trim($_POST['tanggal_lahir'] ?? '');
$bio        = trim($_POST['bio']          ?? '');

// ── Validasi dasar ────────────────────────────────────────────────────────────
if ($nama === '' || $email === '') {
    header('Location: ../pages/profile.php?err=' . urlencode('Nama dan email wajib diisi.'));
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../pages/profile.php?err=' . urlencode('Format email tidak valid.'));
    exit;
}

// ── Cek duplikat email (kecuali milik sendiri) ────────────────────────────────
$e_esc = mysqli_real_escape_string($conn, $email);
$chk   = mysqli_query($conn, "SELECT id FROM users WHERE email = '$e_esc' AND id != $uid LIMIT 1");
if ($chk && mysqli_num_rows($chk) > 0) {
    header('Location: ../pages/profile.php?err=' . urlencode('Email sudah digunakan akun lain.'));
    exit;
}

// ── Handle upload foto profil ─────────────────────────────────────────────────
$foto_existing = trim($_POST['foto_existing'] ?? 'avatar5.png');
$foto = $foto_existing;

if (isset($_FILES['foto_file']) && $_FILES['foto_file']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $mime    = mime_content_type($_FILES['foto_file']['tmp_name']);
    if (in_array($mime, $allowed)) {
        $ext      = pathinfo($_FILES['foto_file']['name'], PATHINFO_EXTENSION);
        $filename = 'avatar_' . $uid . '_' . time() . '.' . strtolower($ext);
        $dest     = __DIR__ . '/../dist/img/' . $filename;
        if (move_uploaded_file($_FILES['foto_file']['tmp_name'], $dest)) {
            $foto = $filename;
        }
    }
}

// ── Escape semua input ────────────────────────────────────────────────────────
$n_esc    = mysqli_real_escape_string($conn, $nama);
$t_esc    = mysqli_real_escape_string($conn, $telepon);
$f_esc    = mysqli_real_escape_string($conn, $foto);
$k_esc    = mysqli_real_escape_string($conn, $kota);
$ng_esc   = mysqli_real_escape_string($conn, $negara);
$b_esc    = mysqli_real_escape_string($conn, $bio);
$tgl_val  = ($tgl_lahir !== '') ? "'$tgl_lahir'" : 'NULL';

// ── UPDATE tabel users — hanya milik user yang login ─────────────────────────
mysqli_query($conn,
    "UPDATE users
     SET nama_lengkap = '$n_esc', email = '$e_esc', no_telepon = '$t_esc',
         foto_profil  = '$f_esc', updated_at = NOW()
     WHERE id = $uid"
);

// ── UPDATE / INSERT tabel user_profiles ──────────────────────────────────────
$chk_prof = mysqli_query($conn, "SELECT user_id FROM user_profiles WHERE user_id = $uid LIMIT 1");
if ($chk_prof && mysqli_num_rows($chk_prof) > 0) {
    mysqli_query($conn,
        "UPDATE user_profiles
         SET bio = '$b_esc', kota = '$k_esc', negara = '$ng_esc',
             tanggal_lahir = $tgl_val, updated_at = NOW()
         WHERE user_id = $uid"
    );
} else {
    mysqli_query($conn,
        "INSERT INTO user_profiles (user_id, bio, kota, negara, tanggal_lahir, updated_at)
         VALUES ($uid, '$b_esc', '$k_esc', '$ng_esc', $tgl_val, NOW())"
    );
}

// ── Update session nama_lengkap ───────────────────────────────────────────────
$_SESSION['nama_lengkap'] = $nama;

header('Location: ../pages/profile.php?ok=' . urlencode('Profil berhasil diperbarui.'));
exit;
