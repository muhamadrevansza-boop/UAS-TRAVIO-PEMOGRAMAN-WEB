<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin(); // Hanya admin yang bisa update status booking

$id = (int)($_POST['id'] ?? 0);
if (!$id) {
    header('Location: ../pages/bookings_manage.php');
    exit;
}

$nama_pemesan   = trim($_POST['nama_pemesan']   ?? '');
$travel_date    = trim($_POST['travel_date']    ?? '');
$jumlah_tamu    = max(1, (int)($_POST['jumlah_tamu'] ?? 1));
$total_harga    = (int)($_POST['total_harga']   ?? 0);
$status         = trim($_POST['status']         ?? 'pending');
$catatan_khusus = trim($_POST['catatan_khusus'] ?? '');

$valid_statuses = ['pending', 'confirmed', 'cancelled', 'completed'];
if (!in_array($status, $valid_statuses)) $status = 'pending';

// ── Jika admin set cancelled dan belum ada refund, buat refund otomatis ───────
if ($status === 'cancelled') {
    $bk_res = mysqli_query($conn, "SELECT user_id, total_harga, status FROM bookings WHERE id = $id LIMIT 1");
    if ($bk_res && mysqli_num_rows($bk_res) > 0) {
        $bk = mysqli_fetch_assoc($bk_res);
        if ($bk['status'] !== 'cancelled') { // hanya jika belum cancelled
            $ref_dup = mysqli_query($conn, "SELECT id FROM refunds WHERE booking_id = $id LIMIT 1");
            if (!$ref_dup || mysqli_num_rows($ref_dup) === 0) {
                $buid    = (int)$bk['user_id'];
                $jumlah  = (int)$bk['total_harga'];
                $rek_res = mysqli_query($conn,
                    "SELECT id FROM rekening WHERE user_id = $buid AND is_primary = 1 LIMIT 1"
                );
                $rek_id = ($rek_res && mysqli_num_rows($rek_res) > 0)
                    ? (int)mysqli_fetch_assoc($rek_res)['id']
                    : null;
                $rek_val = $rek_id ? $rek_id : 'NULL';
                mysqli_query($conn,
                    "INSERT INTO refunds (booking_id, user_id, rekening_id, jumlah, status, catatan, created_at, updated_at)
                     VALUES ($id, $buid, $rek_val, $jumlah, 'pending', 'Dibatalkan oleh Admin', NOW(), NOW())"
                );
            }
        }
    }
}

$n_esc   = mysqli_real_escape_string($conn, $nama_pemesan);
$cat_esc = mysqli_real_escape_string($conn, $catatan_khusus);

mysqli_query($conn,
    "UPDATE bookings
     SET nama_pemesan = '$n_esc', travel_date = '$travel_date',
         jumlah_tamu = $jumlah_tamu, total_harga = $total_harga,
         status = '$status', catatan_khusus = '$cat_esc', updated_at = NOW()
     WHERE id = $id"
);

header('Location: ../pages/bookings_manage.php?ok=' . urlencode('Booking berhasil diperbarui.'));
exit;
