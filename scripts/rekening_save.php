<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser(); // Hanya user biasa — admin tidak punya rekening

$uid = (int)$_SESSION['user_id'];

$id          = (int)($_POST['id']          ?? 0);
$nama_bank   = trim($_POST['nama_bank']    ?? '');
$no_rekening = trim($_POST['no_rekening']  ?? '');
$nama_pemilik= trim($_POST['nama_pemilik'] ?? '');
$is_primary  = isset($_POST['is_primary']) ? 1 : 0;

// ── Validasi ──────────────────────────────────────────────────────────────────
if ($nama_bank === '' || $no_rekening === '' || $nama_pemilik === '') {
    header('Location: ../pages/profile.php?err=' . urlencode('Semua field rekening wajib diisi.'));
    exit;
}

$bank_e  = mysqli_real_escape_string($conn, $nama_bank);
$no_e    = mysqli_real_escape_string($conn, $no_rekening);
$pemilik_e = mysqli_real_escape_string($conn, $nama_pemilik);

// ── Jika set utama, reset semua is_primary milik user ini dulu ───────────────
if ($is_primary) {
    mysqli_query($conn,
        "UPDATE rekening SET is_primary = 0 WHERE user_id = $uid"
    );
}

if ($id > 0) {
    // ── UPDATE — wajib filter user_id agar tidak bisa ubah rekening user lain ─
    $chk = mysqli_query($conn,
        "SELECT id FROM rekening WHERE id = $id AND user_id = $uid LIMIT 1"
    );
    if (!$chk || mysqli_num_rows($chk) === 0) {
        header('Location: ../pages/profile.php?err=' . urlencode('Rekening tidak ditemukan.'));
        exit;
    }
    mysqli_query($conn,
        "UPDATE rekening
         SET nama_bank = '$bank_e', no_rekening = '$no_e',
             nama_pemilik = '$pemilik_e', is_primary = $is_primary, updated_at = NOW()
         WHERE id = $id AND user_id = $uid"
    );
    $msg = 'Rekening berhasil diperbarui.';
} else {
    // ── INSERT baru — user_id dari session ────────────────────────────────────
    // Jika belum ada rekening sama sekali, otomatis jadikan utama
    $count_res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM rekening WHERE user_id = $uid");
    $count     = $count_res ? (int)(mysqli_fetch_assoc($count_res)['c'] ?? 0) : 0;
    if ($count === 0) $is_primary = 1;

    mysqli_query($conn,
        "INSERT INTO rekening (user_id, nama_bank, no_rekening, nama_pemilik, is_primary, created_at, updated_at)
         VALUES ($uid, '$bank_e', '$no_e', '$pemilik_e', $is_primary, NOW(), NOW())"
    );
    $msg = 'Rekening berhasil ditambahkan.';
}

header('Location: ../pages/profile.php?ok=' . urlencode($msg));
exit;
