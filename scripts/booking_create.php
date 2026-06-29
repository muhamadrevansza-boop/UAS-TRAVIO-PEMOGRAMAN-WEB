<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser(); // Hanya user — admin tidak bisa buat booking

$uid = (int)$_SESSION['user_id'];

// ── Ambil & sanitasi input ────────────────────────────────────────────────────
$package_id    = trim($_POST['package_id']    ?? '');
$nama_pemesan  = trim($_POST['nama_pemesan']  ?? '');
$travel_date   = trim($_POST['travel_date']   ?? '');
$jumlah_tamu   = max(1, (int)($_POST['jumlah_tamu'] ?? 1));
$catatan       = trim($_POST['catatan_khusus'] ?? '');

// ── Validasi field wajib ──────────────────────────────────────────────────────
if (!$package_id || !$nama_pemesan || !$travel_date) {
    header('Location: ../pages/booking.php?err=' . urlencode('Semua field wajib diisi.'));
    exit;
}

// ── Validasi tanggal: tidak boleh di masa lalu ────────────────────────────────
if ($travel_date < date('Y-m-d')) {
    header('Location: ../pages/booking.php?err=' . urlencode('Tanggal perjalanan tidak boleh di masa lalu.'));
    exit;
}

// ── Validasi package ada di DB ────────────────────────────────────────────────
$pkg_esc = mysqli_real_escape_string($conn, $package_id);
$pkg_res = mysqli_query($conn, "SELECT * FROM packages WHERE id = '$pkg_esc' LIMIT 1");
if (!$pkg_res || mysqli_num_rows($pkg_res) === 0) {
    header('Location: ../pages/booking.php?err=' . urlencode('Paket wisata tidak ditemukan.'));
    exit;
}
$pkg = mysqli_fetch_assoc($pkg_res);

// ── Validasi seats tersedia ───────────────────────────────────────────────────
if ((int)$pkg['seats'] < $jumlah_tamu) {
    header('Location: ../pages/booking.php?err=' . urlencode('Kursi tidak cukup. Tersisa ' . $pkg['seats'] . ' kursi.'));
    exit;
}

// ── Validasi upload bukti pembayaran (wajib) ──────────────────────────────────
if (!isset($_FILES['bukti_pembayaran']) || $_FILES['bukti_pembayaran']['error'] !== UPLOAD_ERR_OK) {
    header('Location: ../pages/booking.php?err=' . urlencode('Bukti pembayaran wajib diupload.'));
    exit;
}

$allowed_mime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'];
$file_mime    = mime_content_type($_FILES['bukti_pembayaran']['tmp_name']);
if (!in_array($file_mime, $allowed_mime)) {
    header('Location: ../pages/booking.php?err=' . urlencode('Format file tidak didukung. Gunakan JPG, PNG, atau PDF.'));
    exit;
}
if ($_FILES['bukti_pembayaran']['size'] > 5 * 1024 * 1024) { // max 5MB
    header('Location: ../pages/booking.php?err=' . urlencode('Ukuran file maksimal 5MB.'));
    exit;
}

$ext      = strtolower(pathinfo($_FILES['bukti_pembayaran']['name'], PATHINFO_EXTENSION));
$filename = 'bukti_' . $uid . '_' . time() . '.' . $ext;
$dir      = __DIR__ . '/../dist/img/payments/';
$dest     = $dir . $filename;

// Buat folder jika belum ada (safeguard untuk fresh install)
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

if (!move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $dest)) {
    header('Location: ../pages/booking.php?err=' . urlencode('Gagal mengupload file. Silakan coba lagi.'));
    exit;
}

// ── Hitung total harga ────────────────────────────────────────────────────────
$total_harga = (int)$pkg['price'] * $jumlah_tamu;

// ── Generate booking code: TRV-YYYYMMDD-XXXX ─────────────────────────────────
$booking_code = 'TRV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
// Pastikan unik
while (true) {
    $bc_esc = mysqli_real_escape_string($conn, $booking_code);
    $dup    = mysqli_query($conn, "SELECT id FROM bookings WHERE booking_code = '$bc_esc' LIMIT 1");
    if (!$dup || mysqli_num_rows($dup) === 0) break;
    $booking_code = 'TRV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
}

// ── Escape input ──────────────────────────────────────────────────────────────
$n_esc   = mysqli_real_escape_string($conn, $nama_pemesan);
$td_esc  = mysqli_real_escape_string($conn, $travel_date);
$cat_esc = mysqli_real_escape_string($conn, $catatan);
$f_esc   = mysqli_real_escape_string($conn, $filename);

// ── INSERT ke tabel bookings — user_id dari session ───────────────────────────
$ins = mysqli_query($conn,
    "INSERT INTO bookings
        (booking_code, user_id, package_id, nama_pemesan, travel_date,
         jumlah_tamu, catatan_khusus, total_harga, bukti_pembayaran, status, created_at, updated_at)
     VALUES
        ('$bc_esc', $uid, '$pkg_esc', '$n_esc', '$td_esc',
         $jumlah_tamu, '$cat_esc', $total_harga, '$f_esc', 'pending', NOW(), NOW())"
);

if (!$ins) {
    // Hapus file yang sudah terupload jika INSERT gagal
    @unlink($dest);
    header('Location: ../pages/booking.php?err=' . urlencode('Gagal menyimpan booking. Silakan coba lagi.'));
    exit;
}

header('Location: ../pages/booking.php?ok=' . urlencode('Booking berhasil dibuat! Kode: ' . $booking_code . '. Menunggu konfirmasi admin.'));
exit;
