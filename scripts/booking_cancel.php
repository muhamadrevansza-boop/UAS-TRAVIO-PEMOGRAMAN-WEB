<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$uid = (int)$_SESSION['user_id'];
$id  = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: ../pages/booking.php?err=' . urlencode('ID booking tidak valid.'));
    exit;
}

// ── Verifikasi booking milik user yang login ──────────────────────────────────
$chk = mysqli_query($conn,
    "SELECT id, status, total_harga, booking_code FROM bookings
     WHERE id = $id AND user_id = $uid LIMIT 1"
);
if (!$chk || mysqli_num_rows($chk) === 0) {
    header('Location: ../pages/booking.php?err=' . urlencode('Booking tidak ditemukan.'));
    exit;
}
$bk = mysqli_fetch_assoc($chk);

// ── Hanya bisa cancel jika pending atau confirmed ─────────────────────────────
if (!in_array($bk['status'], ['pending', 'confirmed'])) {
    header('Location: ../pages/booking.php?err=' . urlencode('Booking tidak dapat dibatalkan dengan status ' . $bk['status'] . '.'));
    exit;
}

// ── Cek apakah sudah ada refund untuk booking ini ────────────────────────────
$dup_ref = mysqli_query($conn, "SELECT id FROM refunds WHERE booking_id = $id LIMIT 1");
if ($dup_ref && mysqli_num_rows($dup_ref) > 0) {
    header('Location: ../pages/booking.php?err=' . urlencode('Refund untuk booking ini sudah pernah diajukan.'));
    exit;
}

// ── UPDATE status booking → cancelled — WHERE user_id = $uid ─────────────────
mysqli_query($conn,
    "UPDATE bookings SET status = 'cancelled', updated_at = NOW()
     WHERE id = $id AND user_id = $uid"
);

// ── Cari rekening utama user untuk tujuan refund ─────────────────────────────
$rek_res = mysqli_query($conn,
    "SELECT id FROM rekening WHERE user_id = $uid AND is_primary = 1 LIMIT 1"
);
$rekening_id = null;
if ($rek_res && mysqli_num_rows($rek_res) > 0) {
    $rekening_id = (int)mysqli_fetch_assoc($rek_res)['id'];
}

// ── INSERT ke tabel refunds ───────────────────────────────────────────────────
$jumlah     = (int)$bk['total_harga'];
$rek_val    = $rekening_id ? $rekening_id : 'NULL';

mysqli_query($conn,
    "INSERT INTO refunds (booking_id, user_id, rekening_id, jumlah, status, created_at, updated_at)
     VALUES ($id, $uid, $rek_val, $jumlah, 'pending', NOW(), NOW())"
);

$pesan = 'Booking ' . $bk['booking_code'] . ' berhasil dibatalkan.';
if ($rekening_id) {
    $pesan .= ' Refund $' . number_format($jumlah) . ' akan diproses ke rekening utama Anda.';
} else {
    $pesan .= ' Harap tambahkan rekening bank di halaman Profile untuk proses refund.';
}

header('Location: ../pages/booking.php?ok=' . urlencode($pesan));
exit;
