<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = $_POST['id'] ?? '';
if ($id) {
    $id_e = mysqli_real_escape_string($conn, $id);
    mysqli_query($conn, "DELETE FROM destinations WHERE id = '$id_e'");
}

header('Location: ../pages/destinations_manage.php');
exit;
?>