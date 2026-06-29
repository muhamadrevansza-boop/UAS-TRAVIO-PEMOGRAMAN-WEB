<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$page_title = 'Edit Booking';
$breadcrumb_parent = 'Admin';

$id = $_GET['id'] ?? '';
$editing = false;
$data = [
    'id' => '',
    'booking_code' => '',
    'user_id' => '',
    'package_id' => '',
    'nama_pemesan' => '',
    'travel_date' => '',
    'jumlah_tamu' => 1,
    'catatan_khusus' => '',
    'total_harga' => 0,
    'status' => 'pending',
    'created_at' => '',
];

if ($id) {
    $id_e = mysqli_real_escape_string($conn, $id);
    $query = "SELECT * FROM bookings WHERE id = '$id_e' LIMIT 1";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);
        $editing = true;
    }
}

$statuses = ['pending', 'confirmed', 'cancelled', 'completed'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title>Edit Booking | Travio</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
    <link href="../dist/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../dist/css/nucleo-svg.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link id="pagestyle" href="../dist/css/material-dashboard.css" rel="stylesheet" />
    <link rel="stylesheet" href="../dist/css/destination-form.css">
</head>
<body class="g-sidenav-show bg-gray-100">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <?php include __DIR__ . '/../includes/navbar.php'; ?>
        <div class="container-fluid py-4">
            <div class="destination-form-card card shadow-sm p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h3 class="mb-1">Edit Booking</h3>
                        <p class="text-secondary mb-0">Update booking status and information.</p>
                    </div>
                    <a class="btn btn-outline-secondary btn-sm" href="bookings_manage.php">Back to List</a>
                </div>
                <?php if ($editing): ?>
                    <form class="row g-3" method="post" action="../scripts/booking_save.php">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">
                        <div class="col-md-6">
                            <label class="form-label">Booking Code</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($data['booking_code']) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Created At</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($data['created_at']) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="nama_pemesan" value="<?= htmlspecialchars($data['nama_pemesan']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Travel Date</label>
                            <input type="date" class="form-control" name="travel_date" value="<?= htmlspecialchars($data['travel_date']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Number of Guests</label>
                            <input type="number" class="form-control" name="jumlah_tamu" value="<?= htmlspecialchars($data['jumlah_tamu']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Total Price</label>
                            <input type="number" class="form-control" name="total_harga" value="<?= htmlspecialchars($data['total_harga']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="status">
                                <?php foreach ($statuses as $st): ?>
                                    <option value="<?= $st ?>" <?= $data['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Special Notes</label>
                            <textarea class="form-control" name="catatan_khusus" rows="3"><?= htmlspecialchars($data['catatan_khusus']) ?></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2 justify-content-end">
                            <button type="submit" class="btn btn-dark px-4">Update</button>
                            <a class="btn btn-outline-secondary px-4" href="bookings_manage.php">Cancel</a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning">Booking not found.</div>
                <?php endif; ?>
            </div>
            <?php include __DIR__ . '/../includes/footer.php'; ?>
        </div>
    </main>
    <script src="../dist/js/core/popper.min.js"></script>
    <script src="../dist/js/core/bootstrap.min.js"></script>
    <script src="../dist/js/material-dashboard.min.js?v=3.2.0"></script>
</body>
</html>
