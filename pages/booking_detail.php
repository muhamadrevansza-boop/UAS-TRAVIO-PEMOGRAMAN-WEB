<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id   = (int)($_GET['id'] ?? 0);
$data = null;

if ($id > 0) {
    $res = mysqli_query($conn,
        "SELECT b.id, b.booking_code, b.travel_date, b.jumlah_tamu, b.total_harga,
                b.status, b.catatan_khusus, b.nama_pemesan, b.bukti_pembayaran,
                b.created_at, b.updated_at,
                u.username, u.nama_lengkap, u.email, u.no_telepon,
                p.name AS package_name, p.location AS package_location,
                p.days AS package_days, p.price AS package_price
         FROM bookings b
         LEFT JOIN users u ON u.id = b.user_id
         LEFT JOIN packages p ON p.id = b.package_id
         WHERE b.id = $id
         LIMIT 1"
    );
    if ($res && mysqli_num_rows($res) === 1) {
        $data = mysqli_fetch_assoc($res);
    }
}

// Refund info jika ada
$refund = null;
if ($data) {
    $rr = mysqli_query($conn,
        "SELECT rf.id, rf.jumlah, rf.status, rf.catatan, rf.created_at,
                rk.nama_bank, rk.no_rekening, rk.nama_pemilik
         FROM refunds rf
         LEFT JOIN rekening rk ON rk.id = rf.rekening_id
         WHERE rf.booking_id = $id
         LIMIT 1"
    );
    if ($rr && mysqli_num_rows($rr) > 0) {
        $refund = mysqli_fetch_assoc($rr);
    }
}

$badge_map = [
    'pending'   => 'warning',
    'confirmed' => 'success',
    'cancelled' => 'danger',
    'completed' => 'info',
];
$badge = $badge_map[$data['status'] ?? ''] ?? 'secondary';

// Tentukan tipe bukti pembayaran
$bukti_file = $data['bukti_pembayaran'] ?? '';
$bukti_ext  = strtolower(pathinfo($bukti_file, PATHINFO_EXTENSION));
$bukti_is_pdf   = $bukti_ext === 'pdf';
$bukti_is_image = in_array($bukti_ext, ['jpg','jpeg','png','gif','webp']);
$bukti_path = '../dist/img/payments/' . htmlspecialchars($bukti_file);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title>Travio | Booking Detail</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900"/>
    <link href="../dist/css/nucleo-icons.css" rel="stylesheet"/>
    <link href="../dist/css/nucleo-svg.css" rel="stylesheet"/>
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link id="pagestyle" href="../dist/css/material-dashboard.css" rel="stylesheet"/>
    <style>
        .detail-section { background:#f8f9fa; border-radius:12px; padding:20px 24px; margin-bottom:16px; }
        .detail-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#8392a5; margin-bottom:4px; }
        .detail-value { font-size:14px; font-weight:600; color:#344767; margin-bottom:0; }
        .bukti-preview { max-width:100%; max-height:340px; border-radius:10px; border:1px solid #dee2e6; cursor:zoom-in; }
        .bukti-placeholder { background:#f8f9fa; border:2px dashed #dee2e6; border-radius:10px; padding:32px; text-align:center; color:#adb5bd; }
        .refund-badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:700; }
        .refund-pending  { background:#fff3cd; color:#856404; }
        .refund-approved { background:#d4edda; color:#155724; }
        .refund-rejected { background:#f8d7da; color:#721c24; }
    </style>
</head>
<body class="g-sidenav-show bg-gray-100">
<?php include '../includes/sidebar.php'; ?>
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <?php include '../includes/navbar.php'; ?>
    <div class="container-fluid py-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0 font-weight-bolder">Booking Detail</h4>
                <?php if ($data): ?>
                <p class="text-sm text-secondary mb-0"><?= htmlspecialchars($data['booking_code']) ?></p>
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
                <?php if ($data): ?>
                <a href="booking_form.php?id=<?= (int)$data['id'] ?>"
                   class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-pencil-fill me-1"></i>Edit Status
                </a>
                <?php endif; ?>
                <a href="bookings_manage.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>

        <?php if (!$data): ?>
        <div class="card shadow-sm p-4 text-center text-secondary">
            <i class="material-symbols-rounded d-block mb-2" style="font-size:48px;color:#ccc">search_off</i>
            <h6>Booking tidak ditemukan.</h6>
            <a href="bookings_manage.php" class="btn bg-gradient-dark btn-sm mt-2">Kembali ke Manage Booking</a>
        </div>

        <?php else: ?>
        <div class="row g-4">

            <!-- Kolom Kiri -->
            <div class="col-lg-8">

                <!-- Status & Kode -->
                <div class="detail-section mb-3">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="detail-label">Kode Booking</div>
                            <div class="detail-value font-monospace fs-6"><?= htmlspecialchars($data['booking_code']) ?></div>
                        </div>
                        <div class="col-sm-3">
                            <div class="detail-label">Status</div>
                            <span class="badge badge-sm bg-gradient-<?= $badge ?> mt-1"><?= ucfirst($data['status']) ?></span>
                        </div>
                        <div class="col-sm-3">
                            <div class="detail-label">Dibuat</div>
                            <div class="detail-value text-sm"><?= date('d M Y H:i', strtotime($data['created_at'])) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Info Customer -->
                <div class="detail-section">
                    <h6 class="fw-bold mb-3">
                        <i class="material-symbols-rounded me-2 text-dark" style="font-size:18px;vertical-align:-4px">person</i>
                        Informasi Customer
                    </h6>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="detail-label">Nama Pemesan (di tiket)</div>
                            <div class="detail-value"><?= htmlspecialchars($data['nama_pemesan'] ?: '-') ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Nama Akun</div>
                            <div class="detail-value"><?= htmlspecialchars($data['nama_lengkap'] ?: '-') ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Username</div>
                            <div class="detail-value">@<?= htmlspecialchars($data['username'] ?: '-') ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Email</div>
                            <div class="detail-value"><?= htmlspecialchars($data['email'] ?: '-') ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">No. Telepon</div>
                            <div class="detail-value"><?= htmlspecialchars($data['no_telepon'] ?: '-') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Info Booking -->
                <div class="detail-section">
                    <h6 class="fw-bold mb-3">
                        <i class="material-symbols-rounded me-2 text-dark" style="font-size:18px;vertical-align:-4px">calendar_month</i>
                        Informasi Booking
                    </h6>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="detail-label">Paket Wisata</div>
                            <div class="detail-value"><?= htmlspecialchars($data['package_name'] ?: '-') ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Lokasi</div>
                            <div class="detail-value"><?= htmlspecialchars($data['package_location'] ?: '-') ?></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="detail-label">Tanggal Perjalanan</div>
                            <div class="detail-value"><?= htmlspecialchars($data['travel_date']) ?></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="detail-label">Durasi</div>
                            <div class="detail-value"><?= (int)($data['package_days'] ?? 0) ?> Hari</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="detail-label">Jumlah Tamu</div>
                            <div class="detail-value"><?= (int)$data['jumlah_tamu'] ?> Orang</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Harga per Orang</div>
                            <div class="detail-value">$<?= number_format((int)($data['package_price'] ?? 0)) ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Total Harga</div>
                            <div class="detail-value fs-6 text-success">$<?= number_format((int)$data['total_harga']) ?></div>
                        </div>
                        <?php if ($data['catatan_khusus']): ?>
                        <div class="col-12">
                            <div class="detail-label">Catatan Khusus</div>
                            <div class="detail-value"><?= nl2br(htmlspecialchars($data['catatan_khusus'])) ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Refund Info (jika ada) -->
                <?php if ($refund): ?>
                <div class="detail-section">
                    <h6 class="fw-bold mb-3">
                        <i class="material-symbols-rounded me-2 text-dark" style="font-size:18px;vertical-align:-4px">currency_exchange</i>
                        Informasi Refund
                    </h6>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="detail-label">Jumlah Refund</div>
                            <div class="detail-value text-danger">$<?= number_format((int)$refund['jumlah']) ?></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="detail-label">Status Refund</div>
                            <span class="refund-badge refund-<?= $refund['status'] ?>"><?= ucfirst($refund['status']) ?></span>
                        </div>
                        <div class="col-sm-4">
                            <div class="detail-label">Tanggal Request</div>
                            <div class="detail-value text-sm"><?= date('d M Y', strtotime($refund['created_at'])) ?></div>
                        </div>
                        <?php if ($refund['nama_bank']): ?>
                        <div class="col-sm-6">
                            <div class="detail-label">Rekening Tujuan</div>
                            <div class="detail-value">
                                <?= htmlspecialchars($refund['nama_bank']) ?> —
                                <span class="font-monospace"><?= htmlspecialchars($refund['no_rekening']) ?></span>
                            </div>
                            <div class="text-xs text-secondary"><?= htmlspecialchars($refund['nama_pemilik']) ?></div>
                        </div>
                        <?php else: ?>
                        <div class="col-sm-6">
                            <div class="detail-label">Rekening Tujuan</div>
                            <div class="text-xs text-danger">Rekening belum terdaftar</div>
                        </div>
                        <?php endif; ?>
                        <?php if ($refund['catatan']): ?>
                        <div class="col-12">
                            <div class="detail-label">Catatan</div>
                            <div class="detail-value text-sm"><?= htmlspecialchars($refund['catatan']) ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div><!-- /col-lg-8 -->

            <!-- Kolom Kanan: Bukti Pembayaran -->
            <div class="col-lg-4">
                <div class="card shadow-sm h-auto">
                    <div class="card-header pb-0">
                        <h6 class="mb-0">
                            <i class="material-symbols-rounded me-2 text-dark" style="font-size:18px;vertical-align:-4px">receipt</i>
                            Bukti Pembayaran
                        </h6>
                    </div>
                    <div class="card-body pt-3">
                        <?php if ($bukti_file && $bukti_is_image): ?>
                            <img src="<?= $bukti_path ?>"
                                 alt="Bukti Pembayaran"
                                 class="bukti-preview w-100"
                                 onclick="openBuktiModal('<?= $bukti_path ?>')"
                                 onerror="this.parentNode.innerHTML='<div class=bukti-placeholder><i class=bi bi-image style=font-size:32px></i><p class=mt-2 mb-0>File tidak ditemukan</p></div>'">
                            <p class="text-xs text-secondary mt-2 mb-0 text-center">
                                Klik gambar untuk perbesar
                            </p>
                            <div class="mt-2 text-center">
                                <a href="<?= $bukti_path ?>" target="_blank" download
                                   class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-download me-1"></i>Download
                                </a>
                            </div>

                        <?php elseif ($bukti_file && $bukti_is_pdf): ?>
                            <div class="text-center py-3">
                                <i class="bi bi-file-earmark-pdf-fill text-danger d-block mb-2" style="font-size:48px"></i>
                                <p class="text-sm text-secondary mb-3">Bukti pembayaran dalam format PDF</p>
                                <a href="<?= $bukti_path ?>" target="_blank"
                                   class="btn bg-gradient-dark btn-sm">
                                    <i class="bi bi-eye me-1"></i>Buka PDF
                                </a>
                                <a href="<?= $bukti_path ?>" download
                                   class="btn btn-outline-secondary btn-sm ms-1">
                                    <i class="bi bi-download me-1"></i>Download
                                </a>
                            </div>

                        <?php elseif ($bukti_file): ?>
                            <div class="bukti-placeholder">
                                <i class="bi bi-file-earmark" style="font-size:32px"></i>
                                <p class="mt-2 mb-1 text-sm">Format file tidak dikenali</p>
                                <a href="<?= $bukti_path ?>" target="_blank" class="btn btn-outline-secondary btn-sm mt-1">
                                    <i class="bi bi-download me-1"></i>Download File
                                </a>
                            </div>

                        <?php else: ?>
                            <div class="bukti-placeholder">
                                <i class="bi bi-image" style="font-size:32px"></i>
                                <p class="mt-2 mb-0 text-sm">Belum ada bukti pembayaran</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div><!-- /col-lg-4 -->

        </div><!-- /row -->
        <?php endif; ?>

        <?php include '../includes/footer.php'; ?>
    </div>
</main>

<!-- Modal Preview Bukti -->
<div class="modal fade" id="buktiModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title">Bukti Pembayaran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-2">
                <img id="buktiModalImg" src="" alt="Bukti" style="max-width:100%;border-radius:8px;">
            </div>
        </div>
    </div>
</div>

<?php include '../includes/settings-panel.php'; ?>
<script src="../dist/js/core/popper.min.js"></script>
<script src="../dist/js/core/bootstrap.min.js"></script>
<script src="../dist/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../dist/js/plugins/smooth-scrollbar.min.js"></script>
<script>
if (navigator.platform.indexOf('Win') > -1 && document.querySelector('#sidenav-scrollbar')) {
    Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
}
function openBuktiModal(src) {
    document.getElementById('buktiModalImg').src = src;
    new bootstrap.Modal(document.getElementById('buktiModal')).show();
}
</script>
<script async defer src="https://buttons.github.io/buttons.js"></script>
<script src="../dist/js/material-dashboard.min.js?v=3.2.0"></script>
</body>
</html>
