<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id      = (int)($_POST['id']      ?? 0);
$status  = trim($_POST['status']   ?? '');
$catatan = trim($_POST['catatan']  ?? '');

$valid = ['approved', 'rejected'];
if ($id <= 0 || !in_array($status, $valid)) {
    header('Location: ../pages/refunds_manage.php?err=' . urlencode('Data tidak valid.'));
    exit;
}

// ── Verifikasi refund ada ─────────────────────────────────────────────────────
$chk = mysqli_query($conn, "SELECT id, status FROM refunds WHERE id = $id LIMIT 1");
if (!$chk || mysqli_num_rows($chk) === 0) {
    header('Location: ../pages/refunds_manage.php?err=' . urlencode('Refund tidak ditemukan.'));
    exit;
}
$rf = mysqli_fetch_assoc($chk);
if ($rf['status'] !== 'pending') {
    header('Location: ../pages/refunds_manage.php?err=' . urlencode('Refund sudah diproses sebelumnya.'));
    exit;
}

$cat_esc = mysqli_real_escape_string($conn, $catatan);

mysqli_query($conn,
    "UPDATE refunds SET status = '$status', catatan = '$cat_esc', updated_at = NOW()
     WHERE id = $id"
);

$msg = $status === 'approved' ? 'Refund berhasil diapprove.' : 'Refund ditolak.';
header('Location: ../pages/refunds_manage.php?ok=' . urlencode($msg));
exit;
