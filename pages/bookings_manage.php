<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

// ── Flash message ─────────────────────────────────────────────────────────────
$flash_ok  = $_GET['ok']  ?? '';
$flash_err = $_GET['err'] ?? '';

// ── Filter ───────────────────────────────────────────────────────────────────
$filter_status = $_GET['status'] ?? '';
$filter_search = trim($_GET['q'] ?? '');

$where = '1=1';
if ($filter_status && in_array($filter_status, ['pending','confirmed','cancelled','completed'])) {
    $st_esc = mysqli_real_escape_string($conn, $filter_status);
    $where .= " AND b.status = '$st_esc'";
}
if ($filter_search) {
    $s_esc = mysqli_real_escape_string($conn, $filter_search);
    $where .= " AND (b.booking_code LIKE '%$s_esc%' OR u.nama_lengkap LIKE '%$s_esc%' OR u.username LIKE '%$s_esc%' OR p.name LIKE '%$s_esc%')";
}

// ── Ambil semua booking (admin lihat semua) ───────────────────────────────────
$bookings = [];
$res = mysqli_query($conn,
    "SELECT b.id, b.booking_code, b.travel_date, b.jumlah_tamu, b.total_harga,
            b.status, b.catatan_khusus, b.nama_pemesan, b.bukti_pembayaran, b.created_at,
            u.username, u.nama_lengkap,
            p.name AS package_name, p.location AS package_location
     FROM bookings b
     LEFT JOIN users u ON u.id = b.user_id
     LEFT JOIN packages p ON p.id = b.package_id
     WHERE $where
     ORDER BY b.created_at DESC"
);
if ($res) while ($row = mysqli_fetch_assoc($res)) $bookings[] = $row;

// ── Stat summary ─────────────────────────────────────────────────────────────
$stats = ['total'=>0,'pending'=>0,'confirmed'=>0,'completed'=>0,'cancelled'=>0];
$sr = mysqli_query($conn,
    "SELECT status, COUNT(*) AS c FROM bookings GROUP BY status"
);
if ($sr) while ($s = mysqli_fetch_assoc($sr)) {
    $stats[$s['status']] = (int)$s['c'];
    $stats['total'] += (int)$s['c'];
}

// ── Refund pending count untuk badge ─────────────────────────────────────────
$rr = mysqli_query($conn, "SELECT COUNT(*) AS c FROM refunds WHERE status='pending'");
$refund_pending = $rr ? (int)(mysqli_fetch_assoc($rr)['c'] ?? 0) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title>Travio | Manage Bookings</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900"/>
    <link href="../dist/css/nucleo-icons.css" rel="stylesheet"/>
    <link href="../dist/css/nucleo-svg.css" rel="stylesheet"/>
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link id="pagestyle" href="../dist/css/material-dashboard.css" rel="stylesheet"/>
    <style>
        .flash-ok  { background:#e8f5e9;color:#2e7d32;border:1px solid #c8e6c9;border-radius:10px;padding:10px 16px;margin-bottom:14px;font-size:13px;font-weight:500; }
        .flash-err { background:#ffebee;color:#c62828;border:1px solid #ffcdd2;border-radius:10px;padding:10px 16px;margin-bottom:14px;font-size:13px;font-weight:500; }
        .bukti-thumb { width:40px;height:40px;object-fit:cover;border-radius:6px;cursor:pointer;border:1px solid #dee2e6; }
        .stat-mini { background:#f8f9fa;border-radius:10px;padding:12px 16px;text-align:center; }
        .stat-mini h5 { margin:0;font-weight:700; }
        .stat-mini p { margin:0;font-size:11px;color:#8392a5; }
        .filter-bar { background:#fff;border-radius:10px;padding:12px 16px;margin-bottom:16px;border:1px solid #e9ecef; }
    </style>
</head>
<body class="g-sidenav-show bg-gray-100">
<?php include '../includes/sidebar.php'; ?>
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <?php include '../includes/navbar.php'; ?>
    <div class="container-fluid py-4">

        <?php if ($flash_ok): ?>
        <div class="flash-ok"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flash_ok) ?></div>
        <?php endif; ?>
        <?php if ($flash_err): ?>
        <div class="flash-err"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($flash_err) ?></div>
        <?php endif; ?>

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0 font-weight-bolder">Manage Bookings</h4>
                <p class="text-sm text-secondary mb-0">Kelola semua booking dari database</p>
            </div>
            <?php if ($refund_pending > 0): ?>
            <a href="refunds_manage.php" class="btn bg-gradient-warning btn-sm position-relative">
                <i class="material-symbols-rounded me-1" style="font-size:16px;vertical-align:-3px">currency_exchange</i>
                Manage Refund
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:10px">
                    <?= $refund_pending ?>
                </span>
            </a>
            <?php else: ?>
            <a href="refunds_manage.php" class="btn btn-outline-dark btn-sm">
                <i class="material-symbols-rounded me-1" style="font-size:16px;vertical-align:-3px">currency_exchange</i>
                Manage Refund
            </a>
            <?php endif; ?>
        </div>

        <!-- Stat Summary -->
        <div class="row g-3 mb-3">
            <?php
            $stat_items = [
                ['label'=>'Total','val'=>$stats['total'],'col'=>'secondary'],
                ['label'=>'Pending','val'=>$stats['pending'],'col'=>'warning'],
                ['label'=>'Confirmed','val'=>$stats['confirmed'],'col'=>'info'],
                ['label'=>'Completed','val'=>$stats['completed'],'col'=>'success'],
                ['label'=>'Cancelled','val'=>$stats['cancelled'],'col'=>'danger'],
            ];
            foreach ($stat_items as $si):
            ?>
            <div class="col">
                <div class="stat-mini">
                    <h5 class="text-<?= $si['col'] ?>"><?= $si['val'] ?></h5>
                    <p><?= $si['label'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar d-flex gap-2 flex-wrap align-items-center">
            <form method="GET" class="d-flex gap-2 flex-wrap flex-grow-1 align-items-center">
                <input type="text" name="q" class="form-control form-control-sm" style="max-width:220px"
                       placeholder="Cari kode, nama, paket..." value="<?= htmlspecialchars($filter_search) ?>">
                <select name="status" class="form-select form-select-sm" style="max-width:150px">
                    <option value="">Semua Status</option>
                    <?php foreach (['pending','confirmed','completed','cancelled'] as $st): ?>
                    <option value="<?= $st ?>" <?= $filter_status === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn bg-gradient-dark btn-sm">Filter</button>
                <a href="bookings_manage.php" class="btn btn-outline-secondary btn-sm">Reset</a>
            </form>
        </div>

        <!-- Tabel Booking -->
        <div class="card shadow-sm">
            <div class="card-body px-0 pb-2">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Kode</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">User</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Paket</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Tgl Travel</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Tamu</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Bukti</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($bookings)): ?>
                            <tr><td colspan="9" class="text-center py-5 text-secondary text-sm">
                                <i class="material-symbols-rounded d-block mb-2" style="font-size:36px;color:#ccc">luggage</i>
                                Belum ada booking<?= $filter_search || $filter_status ? ' sesuai filter' : '' ?>.
                            </td></tr>
                        <?php else: foreach ($bookings as $bk):
                            $badge = ['pending'=>'warning','confirmed'=>'success','cancelled'=>'danger','completed'=>'info'][$bk['status']] ?? 'secondary';
                            $ext   = strtolower(pathinfo($bk['bukti_pembayaran'] ?? '', PATHINFO_EXTENSION));
                            $is_pdf = $ext === 'pdf';
                        ?>
                            <tr>
                                <td class="ps-3">
                                    <span class="text-xs font-weight-bold"><?= htmlspecialchars($bk['booking_code']) ?></span><br>
                                    <span class="text-xxs text-secondary"><?= date('d M Y', strtotime($bk['created_at'])) ?></span>
                                </td>
                                <td>
                                    <span class="text-xs font-weight-bold"><?= htmlspecialchars($bk['nama_pemesan']) ?></span><br>
                                    <span class="text-xxs text-secondary">@<?= htmlspecialchars($bk['username'] ?? '-') ?></span>
                                </td>
                                <td>
                                    <span class="text-xs font-weight-bold"><?= htmlspecialchars($bk['package_name'] ?? '-') ?></span><br>
                                    <span class="text-xxs text-secondary"><?= htmlspecialchars($bk['package_location'] ?? '') ?></span>
                                </td>
                                <td><span class="text-xs"><?= htmlspecialchars($bk['travel_date']) ?></span></td>
                                <td><span class="text-xs"><?= (int)$bk['jumlah_tamu'] ?></span></td>
                                <td><span class="text-xs font-weight-bold">$<?= number_format((int)$bk['total_harga']) ?></span></td>
                                <td>
                                    <?php if ($bk['bukti_pembayaran']): ?>
                                        <?php if ($is_pdf): ?>
                                        <a href="../dist/img/payments/<?= htmlspecialchars($bk['bukti_pembayaran']) ?>"
                                           target="_blank" title="Lihat PDF bukti"
                                           class="btn btn-xs btn-outline-secondary py-1 px-2" style="font-size:11px;border-radius:6px">
                                            <i class="bi bi-file-earmark-pdf"></i> PDF
                                        </a>
                                        <?php else: ?>
                                        <img src="../dist/img/payments/<?= htmlspecialchars($bk['bukti_pembayaran']) ?>"
                                             alt="Bukti" class="bukti-thumb"
                                             onclick="viewBukti('../dist/img/payments/<?= htmlspecialchars($bk['bukti_pembayaran']) ?>')"
                                             onerror="this.parentNode.innerHTML='<span class=text-xxs>–</span>'">
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-xxs text-secondary">–</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-sm bg-gradient-<?= $badge ?>"><?= ucfirst($bk['status']) ?></span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <a href="booking_detail.php?id=<?= (int)$bk['id'] ?>"
                                           class="btn btn-xs btn-outline-dark py-1 px-2" style="font-size:11px;border-radius:6px" title="Detail">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        <button class="btn btn-xs btn-outline-warning py-1 px-2" style="font-size:11px;border-radius:6px" title="Update Status"
                                                onclick="openStatusModal(<?= (int)$bk['id'] ?>,'<?= htmlspecialchars($bk['booking_code']) ?>','<?= $bk['status'] ?>')">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <form method="POST" action="../scripts/booking_delete.php" style="display:inline"
                                              onsubmit="return confirm('Hapus booking <?= htmlspecialchars(addslashes($bk['booking_code'])) ?> secara permanen?')">
                                            <input type="hidden" name="id" value="<?= (int)$bk['id'] ?>">
                                            <button type="submit" class="btn btn-xs btn-outline-danger py-1 px-2" style="font-size:11px;border-radius:6px" title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php include '../includes/footer.php'; ?>
    </div>
</main>

<!-- Modal Preview Bukti -->
<div class="modal fade" id="buktiModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title">Bukti Pembayaran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-2">
                <img id="buktiImg" src="" alt="" style="max-width:100%;border-radius:8px;">
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Status -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Update Status Booking</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../scripts/booking_save.php">
                <div class="modal-body">
                    <input type="hidden" name="id" id="statusBkId">
                    <!-- Kirim field yang diperlukan booking_save.php -->
                    <input type="hidden" name="nama_pemesan"   id="statusNama">
                    <input type="hidden" name="travel_date"    id="statusDate">
                    <input type="hidden" name="jumlah_tamu"    id="statusTamu">
                    <input type="hidden" name="total_harga"    id="statusTotal">
                    <input type="hidden" name="catatan_khusus" id="statusCatatan">

                    <p class="text-sm mb-3">Booking: <strong id="statusCode"></strong></p>
                    <div class="mb-3">
                        <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Status Baru</label>
                        <select name="status" id="statusSelect" class="form-select form-select-sm" required>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="p-2 rounded" style="background:#fff3cd;font-size:12px">
                        <i class="bi bi-info-circle me-1"></i>
                        Jika status diubah ke <strong>Cancelled</strong>, refund otomatis dibuat ke rekening utama user.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn bg-gradient-dark btn-sm px-4">Simpan</button>
                </div>
            </form>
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

// Data semua booking untuk modal (ambil dari PHP ke JS)
const bookingData = <?= json_encode(array_column($bookings, null, 'id')) ?>;

function openStatusModal(id, code, currentStatus) {
    const bk = bookingData[id];
    document.getElementById('statusBkId').value     = id;
    document.getElementById('statusCode').textContent = code;
    document.getElementById('statusSelect').value   = currentStatus;
    // Isi hidden fields dari data yang ada
    if (bk) {
        document.getElementById('statusNama').value    = bk.nama_pemesan    || '';
        document.getElementById('statusDate').value    = bk.travel_date     || '';
        document.getElementById('statusTamu').value    = bk.jumlah_tamu     || 1;
        document.getElementById('statusTotal').value   = bk.total_harga     || 0;
        document.getElementById('statusCatatan').value = bk.catatan_khusus  || '';
    }
    new bootstrap.Modal(document.getElementById('statusModal')).show();
}

function viewBukti(src) {
    document.getElementById('buktiImg').src = src;
    new bootstrap.Modal(document.getElementById('buktiModal')).show();
}

// Auto-hide flash
document.querySelectorAll('.flash-ok,.flash-err').forEach(el => {
    setTimeout(() => el.style.transition = 'opacity .5s', 3500);
    setTimeout(() => el.style.opacity = '0', 4000);
    setTimeout(() => el.style.display = 'none', 4500);
});
</script>
<script async defer src="https://buttons.github.io/buttons.js"></script>
<script src="../dist/js/material-dashboard.min.js?v=3.2.0"></script>
</body>
</html>
