<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$flash_ok  = $_GET['ok']  ?? '';
$flash_err = $_GET['err'] ?? '';

// ── Filter ───────────────────────────────────────────────────────────────────
$filter_status = $_GET['status'] ?? '';
$where = '1=1';
if ($filter_status && in_array($filter_status, ['pending','approved','rejected'])) {
    $st_esc = mysqli_real_escape_string($conn, $filter_status);
    $where .= " AND rf.status = '$st_esc'";
}

// ── Ambil semua refund dengan JOIN lengkap ────────────────────────────────────
$refunds = [];
$res = mysqli_query($conn,
    "SELECT rf.id, rf.jumlah, rf.status, rf.catatan, rf.created_at,
            b.booking_code, b.total_harga AS booking_total,
            u.username, u.nama_lengkap,
            rk.nama_bank, rk.no_rekening, rk.nama_pemilik
     FROM refunds rf
     JOIN bookings b ON b.id = rf.booking_id
     JOIN users u    ON u.id = rf.user_id
     LEFT JOIN rekening rk ON rk.id = rf.rekening_id
     WHERE $where
     ORDER BY
         CASE rf.status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END,
         rf.created_at DESC"
);
if ($res) while ($row = mysqli_fetch_assoc($res)) $refunds[] = $row;

// ── Stat ─────────────────────────────────────────────────────────────────────
$stats = ['total'=>0,'pending'=>0,'approved'=>0,'rejected'=>0,'total_amount'=>0];
$sr = mysqli_query($conn,
    "SELECT status, COUNT(*) AS c, COALESCE(SUM(jumlah),0) AS s FROM refunds GROUP BY status"
);
if ($sr) while ($s = mysqli_fetch_assoc($sr)) {
    $stats[$s['status']] = (int)$s['c'];
    $stats['total'] += (int)$s['c'];
    $stats['total_amount'] += (int)$s['s'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title>Travio | Manage Refunds</title>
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
        .rekening-info { background:#f8f9fa;border-radius:8px;padding:8px 12px;font-size:12px; }
        .stat-mini { background:#f8f9fa;border-radius:10px;padding:12px 16px;text-align:center; }
        .stat-mini h5 { margin:0;font-weight:700; }
        .stat-mini p { margin:0;font-size:11px;color:#8392a5; }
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
                <h4 class="mb-0 font-weight-bolder">Manage Refunds</h4>
                <p class="text-sm text-secondary mb-0">Approve atau tolak permintaan pengembalian dana</p>
            </div>
            <a href="bookings_manage.php" class="btn btn-outline-dark btn-sm">
                <i class="material-symbols-rounded me-1" style="font-size:16px;vertical-align:-3px">arrow_back</i>
                Kembali ke Booking
            </a>
        </div>

        <!-- Stat Cards -->
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="stat-mini"><h5><?= $stats['total'] ?></h5><p>Total Refund</p></div>
            </div>
            <div class="col-md-3">
                <div class="stat-mini"><h5 class="text-warning"><?= $stats['pending'] ?></h5><p>Pending</p></div>
            </div>
            <div class="col-md-3">
                <div class="stat-mini"><h5 class="text-success"><?= $stats['approved'] ?></h5><p>Approved</p></div>
            </div>
            <div class="col-md-3">
                <div class="stat-mini"><h5 class="text-danger"><?= $stats['rejected'] ?></h5><p>Rejected</p></div>
            </div>
        </div>

        <!-- Filter -->
        <div class="d-flex gap-2 mb-3 flex-wrap">
            <?php foreach ([''=>'Semua','pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected'] as $val=>$label): ?>
            <a href="refunds_manage.php?status=<?= urlencode($val) ?>"
               class="btn btn-sm <?= $filter_status === $val ? 'bg-gradient-dark text-white' : 'btn-outline-secondary' ?>">
                <?= $label ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Tabel Refund -->
        <div class="card shadow-sm">
            <div class="card-body px-0 pb-2">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Booking</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">User</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Jumlah</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Rekening Tujuan</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Catatan</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Tgl Request</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($refunds)): ?>
                            <tr><td colspan="8" class="text-center py-5 text-secondary text-sm">
                                <i class="material-symbols-rounded d-block mb-2" style="font-size:36px;color:#ccc">currency_exchange</i>
                                Belum ada refund<?= $filter_status ? ' dengan status ' . $filter_status : '' ?>.
                            </td></tr>
                        <?php else: foreach ($refunds as $rf):
                            $badge = ['pending'=>'warning','approved'=>'success','rejected'=>'danger'][$rf['status']] ?? 'secondary';
                        ?>
                            <tr>
                                <td class="ps-3">
                                    <span class="text-xs font-weight-bold"><?= htmlspecialchars($rf['booking_code']) ?></span>
                                </td>
                                <td>
                                    <span class="text-xs font-weight-bold"><?= htmlspecialchars($rf['nama_lengkap'] ?: $rf['username']) ?></span><br>
                                    <span class="text-xxs text-secondary">@<?= htmlspecialchars($rf['username']) ?></span>
                                </td>
                                <td>
                                    <span class="text-sm font-weight-bold text-dark">$<?= number_format((int)$rf['jumlah']) ?></span>
                                </td>
                                <td>
                                    <?php if ($rf['nama_bank']): ?>
                                    <div class="rekening-info">
                                        <div class="fw-bold"><?= htmlspecialchars($rf['nama_bank']) ?></div>
                                        <div class="font-monospace"><?= htmlspecialchars($rf['no_rekening']) ?></div>
                                        <div class="text-secondary"><?= htmlspecialchars($rf['nama_pemilik']) ?></div>
                                    </div>
                                    <?php else: ?>
                                    <span class="text-xxs text-danger">Rekening belum terdaftar</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-sm bg-gradient-<?= $badge ?>"><?= ucfirst($rf['status']) ?></span>
                                </td>
                                <td>
                                    <span class="text-xs text-secondary">
                                        <?= $rf['catatan'] ? htmlspecialchars($rf['catatan']) : '–' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="text-xs"><?= date('d M Y', strtotime($rf['created_at'])) ?></span>
                                </td>
                                <td>
                                    <?php if ($rf['status'] === 'pending'): ?>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-xs btn-outline-success py-1 px-2" style="font-size:11px;border-radius:6px"
                                                onclick="openRefundModal(<?= (int)$rf['id'] ?>,'approve')" title="Approve">
                                            <i class="bi bi-check-circle-fill"></i> Approve
                                        </button>
                                        <button class="btn btn-xs btn-outline-danger py-1 px-2" style="font-size:11px;border-radius:6px"
                                                onclick="openRefundModal(<?= (int)$rf['id'] ?>,'reject')" title="Reject">
                                            <i class="bi bi-x-circle-fill"></i> Tolak
                                        </button>
                                    </div>
                                    <?php else: ?>
                                    <span class="text-xxs text-secondary">Sudah diproses</span>
                                    <?php endif; ?>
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

<!-- Modal Approve/Reject Refund -->
<div class="modal fade" id="refundModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="refundModalTitle">Konfirmasi Refund</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../scripts/refund_action.php">
                <div class="modal-body">
                    <input type="hidden" name="id"     id="refundId">
                    <input type="hidden" name="status" id="refundStatus">
                    <div class="mb-3 p-3 rounded" id="refundInfoBox" style="background:#f8f9fa;font-size:13px"></div>
                    <div class="mb-3">
                        <label class="form-label text-xs fw-semibold text-uppercase text-secondary">
                            Catatan <span class="fw-normal text-secondary">(opsional untuk approve, wajib untuk tolak)</span>
                        </label>
                        <textarea name="catatan" id="refundCatatan" class="form-control form-control-sm" rows="3"
                                  placeholder="Masukkan catatan..."></textarea>
                        <small class="text-danger d-none" id="catatanError">Catatan wajib diisi saat menolak refund.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm px-4" id="refundSubmitBtn">Konfirmasi</button>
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

function openRefundModal(id, action) {
    document.getElementById('refundId').value     = id;
    document.getElementById('refundStatus').value = action === 'approve' ? 'approved' : 'rejected';
    document.getElementById('refundCatatan').value = '';
    document.getElementById('catatanError').classList.add('d-none');

    const isApprove = action === 'approve';
    document.getElementById('refundModalTitle').textContent = isApprove ? 'Approve Refund' : 'Tolak Refund';
    document.getElementById('refundInfoBox').innerHTML = isApprove
        ? '<i class="bi bi-check-circle-fill text-success me-2"></i>Refund akan disetujui dan dana dikembalikan ke user.'
        : '<i class="bi bi-x-circle-fill text-danger me-2"></i>Refund akan ditolak. Berikan alasan penolakan.';

    const btn = document.getElementById('refundSubmitBtn');
    btn.textContent = isApprove ? 'Approve' : 'Tolak';
    btn.className   = 'btn btn-sm px-4 ' + (isApprove ? 'bg-gradient-success' : 'bg-gradient-danger');

    new bootstrap.Modal(document.getElementById('refundModal')).show();
}

// Validasi catatan wajib saat reject
document.querySelector('#refundModal form')?.addEventListener('submit', function(e) {
    const status  = document.getElementById('refundStatus').value;
    const catatan = document.getElementById('refundCatatan').value.trim();
    if (status === 'rejected' && catatan === '') {
        e.preventDefault();
        document.getElementById('catatanError').classList.remove('d-none');
    }
});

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
