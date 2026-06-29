<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin(); // Hanya admin yang bisa hapus booking secara permanen

$id = (int)($_POST['id'] ?? 0);
if (!$id) {
    header('Location: ../pages/bookings_manage.php');
    exit;
}

mysqli_query($conn, "DELETE FROM bookings WHERE id = $id");

header('Location: ../pages/bookings_manage.php?ok=' . urlencode('Booking berhasil dihapus.'));
exit;
