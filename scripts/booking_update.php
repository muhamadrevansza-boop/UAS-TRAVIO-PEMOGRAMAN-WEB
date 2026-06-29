<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser(); // Hanya user — admin pakai booking_save.php

$uid = (int)$_SESSION['user_id'];
$id  = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: ../pages/booking.php?err=' . urlencode('ID booking tidak valid.'));
    exit;
}

// ── Verifikasi booking milik user DAN masih pending — data ownership ──────────
$chk = mysqli_query($conn,
    "SELECT id, status FROM bookings WHERE id = $id AND user_id = $uid LIMIT 1"
);
if (!$chk || mysqli_num_rows($chk) === 0) {
    header('Location: ../pages/booking.php?err=' . urlencode('Booking tidak ditemukan.'));
    exit;
}
$bk = mysqli_fetch_assoc($chk);
if ($bk['status'] !== 'pending') {
    header('Location: ../pages/booking.php?err=' . urlencode('Booking hanya bisa diubah saat status masih Pending.'));
    exit;
}

$nama_pemesan = trim($_POST['nama_pemesan']  ?? '');
$travel_date  = trim($_POST['travel_date']   ?? '');
$jumlah_tamu  = max(1, (int)($_POST['jumlah_tamu'] ?? 1));
$catatan      = trim($_POST['catatan_khusus'] ?? '');

if (!$nama_pemesan || !$travel_date) {
    header('Location: ../pages/booking.php?err=' . urlencode('Nama dan tanggal wajib diisi.'));
    exit;
}
if ($travel_date < date('Y-m-d')) {
    header('Location: ../pages/booking.php?err=' . urlencode('Tanggal perjalanan tidak boleh di masa lalu.'));
    exit;
}

// ── Ambil harga package untuk recalculate total ───────────────────────────────
$pr = mysqli_query($conn,
    "SELECT p.price FROM bookings b JOIN packages p ON p.id = b.package_id
     WHERE b.id = $id AND b.user_id = $uid LIMIT 1"
);
$price_row  = mysqli_fetch_assoc($pr);
$total_baru = (int)($price_row['price'] ?? 0) * $jumlah_tamu;

$n_esc   = mysqli_real_escape_string($conn, $nama_pemesan);
$td_esc  = mysqli_real_escape_string($conn, $travel_date);
$cat_esc = mysqli_real_escape_string($conn, $catatan);

// ── UPDATE — WHERE id = $id AND user_id = $uid wajib ada ─────────────────────
mysqli_query($conn,
    "UPDATE bookings
     SET nama_pemesan = '$n_esc', travel_date = '$td_esc',
         jumlah_tamu = $jumlah_tamu, catatan_khusus = '$cat_esc',
         total_harga = $total_baru, updated_at = NOW()
     WHERE id = $id AND user_id = $uid AND status = 'pending'"
);

header('Location: ../pages/booking.php?ok=' . urlencode('Booking berhasil diperbarui.'));
exit;
