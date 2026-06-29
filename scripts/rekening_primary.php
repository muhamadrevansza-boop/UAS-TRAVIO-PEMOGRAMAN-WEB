<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser(); // Hanya user

$uid = (int)$_SESSION['user_id'];
$id  = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: ../pages/profile.php?err=' . urlencode('ID rekening tidak valid.'));
    exit;
}

// ── Verifikasi rekening benar-benar milik user yang login ─────────────────────
$chk = mysqli_query($conn,
    "SELECT id FROM rekening WHERE id = $id AND user_id = $uid LIMIT 1"
);
if (!$chk || mysqli_num_rows($chk) === 0) {
    header('Location: ../pages/profile.php?err=' . urlencode('Rekening tidak ditemukan.'));
    exit;
}

// ── Reset semua is_primary milik user ini ─────────────────────────────────────
mysqli_query($conn,
    "UPDATE rekening SET is_primary = 0 WHERE user_id = $uid"
);

// ── Set rekening yang dipilih jadi utama — WHERE user_id = $uid tetap ada ─────
mysqli_query($conn,
    "UPDATE rekening SET is_primary = 1 WHERE id = $id AND user_id = $uid"
);

header('Location: ../pages/profile.php?ok=' . urlencode('Rekening utama berhasil diperbarui.'));
exit;
