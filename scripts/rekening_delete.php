<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser(); // Hanya user

$uid = (int)$_SESSION['user_id'];
$id  = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: ../pages/profile.php?err=' . urlencode('ID rekening tidak valid.'));
    exit;
}

// ── Verifikasi rekening milik user yang login — data ownership ────────────────
$chk = mysqli_query($conn,
    "SELECT id, is_primary FROM rekening WHERE id = $id AND user_id = $uid LIMIT 1"
);
if (!$chk || mysqli_num_rows($chk) === 0) {
    header('Location: ../pages/profile.php?err=' . urlencode('Rekening tidak ditemukan.'));
    exit;
}

$rek = mysqli_fetch_assoc($chk);

// ── Cek apakah rekening ini punya refund pending ──────────────────────────────
$ref_chk = mysqli_query($conn,
    "SELECT id FROM refunds WHERE rekening_id = $id AND status = 'pending' LIMIT 1"
);
if ($ref_chk && mysqli_num_rows($ref_chk) > 0) {
    header('Location: ../pages/profile.php?err=' . urlencode('Rekening tidak bisa dihapus karena ada refund pending yang menggunakan rekening ini.'));
    exit;
}

// ── Hapus rekening — WHERE user_id = $uid memastikan data ownership ───────────
mysqli_query($conn,
    "DELETE FROM rekening WHERE id = $id AND user_id = $uid"
);

// ── Jika yang dihapus adalah rekening utama, set rekening pertama jadi utama ──
if ($rek['is_primary']) {
    $first = mysqli_query($conn,
        "SELECT id FROM rekening WHERE user_id = $uid ORDER BY id ASC LIMIT 1"
    );
    if ($first && mysqli_num_rows($first) > 0) {
        $first_row = mysqli_fetch_assoc($first);
        mysqli_query($conn,
            "UPDATE rekening SET is_primary = 1 WHERE id = {$first_row['id']} AND user_id = $uid"
        );
    }
}

header('Location: ../pages/profile.php?ok=' . urlencode('Rekening berhasil dihapus.'));
exit;
