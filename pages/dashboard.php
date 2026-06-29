<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

// ── Statistik real dari database ──────────────────────────────────────────────
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='user'");
$total_user = (int)(mysqli_fetch_assoc($r)['c'] ?? 0);

$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM destinations");
$total_dest = (int)(mysqli_fetch_assoc($r)['c'] ?? 0);

$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings");
$total_booking = (int)(mysqli_fetch_assoc($r)['c'] ?? 0);

// Aman meski tabel refunds belum ada data
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM refunds");
$total_refund = $r ? (int)(mysqli_fetch_assoc($r)['c'] ?? 0) : 0;

$r = mysqli_query($conn, "SELECT COALESCE(SUM(total_harga),0) AS s FROM bookings WHERE status IN ('confirmed','completed')");
$total_pendapatan = (int)(mysqli_fetch_assoc($r)['s'] ?? 0);

// ── Booking terbaru (10 terakhir) ─────────────────────────────────────────────
$recent = [];
$rb = mysqli_query($conn,
    "SELECT b.booking_code, b.travel_date, b.jumlah_tamu, b.total_harga, b.status,
            u.nama_lengkap, u.username, p.name AS package_name
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     JOIN packages p ON p.id = b.package_id
     ORDER BY b.created_at DESC LIMIT 10"
);
if ($rb) while ($row = mysqli_fetch_assoc($rb)) $recent[] = $row;

// ── Data chart: booking & pendapatan 12 bulan terakhir ───────────────────────
$chart_labels = $chart_booking = $chart_revenue = [];
for ($i = 11; $i >= 0; $i--) {
    $ts  = strtotime("-{$i} months");
    $chart_labels[] = date('M Y', $ts);
    $yr  = date('Y', $ts);
    $mo  = date('m', $ts);
    $cb  = mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings WHERE YEAR(created_at)='$yr' AND MONTH(created_at)='$mo'");
    $chart_booking[] = $cb ? (int)(mysqli_fetch_assoc($cb)['c'] ?? 0) : 0;
    $cr  = mysqli_query($conn, "SELECT COALESCE(SUM(total_harga),0) AS s FROM bookings WHERE status IN ('confirmed','completed') AND YEAR(created_at)='$yr' AND MONTH(created_at)='$mo'");
    $chart_revenue[] = $cr ? (int)(mysqli_fetch_assoc($cr)['s'] ?? 0) : 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title>Travio | Dashboard Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900"/>
    <link href="../dist/css/nucleo-icons.css" rel="stylesheet"/>
    <link href="../dist/css/nucleo-svg.css" rel="stylesheet"/>
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0"/>
    <link id="pagestyle" href="../dist/css/material-dashboard.css" rel="stylesheet"/>
</head>
<body class="g-sidenav-show bg-gray-100">
<?php include '../includes/sidebar.php'; ?>
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <?php include '../includes/navbar.php'; ?>
    <div class="container-fluid py-2">

        <div class="row mb-2">
            <div class="ms-3">
                <h3 class="mb-0 h4 font-weight-bolder">Dashboard Admin</h3>
                <p class="mb-4 text-sm">Data real-time dari database Travio</p>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="row">
            <?php
            $cards = [
                ['label' => 'Total User',        'value' => number_format($total_user),              'icon' => 'group',             'foot' => 'Akun terdaftar sebagai user'],
                ['label' => 'Total Destination', 'value' => number_format($total_dest),              'icon' => 'explore',           'foot' => 'Destinasi aktif di database'],
                ['label' => 'Total Booking',     'value' => number_format($total_booking),           'icon' => 'calendar_month',    'foot' => 'Semua transaksi booking'],
                ['label' => 'Total Refund',      'value' => number_format($total_refund),            'icon' => 'currency_exchange', 'foot' => 'Permintaan refund masuk'],
                ['label' => 'Total Pendapatan',  'value' => '$' . number_format($total_pendapatan),  'icon' => 'payments',          'foot' => 'Booking confirmed & completed'],
            ];
            foreach ($cards as $c): ?>
            <div class="col-xl-4 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-header p-2 ps-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-sm mb-0 text-capitalize"><?= $c['label'] ?></p>
                                <h4 class="mb-0"><?= $c['value'] ?></h4>
                            </div>
                            <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark text-center border-radius-lg">
                                <i class="material-symbols-rounded opacity-10"><?= $c['icon'] ?></i>
                            </div>
                        </div>
                    </div>
                    <hr class="dark horizontal my-0">
                    <div class="card-footer p-2 ps-3">
                        <p class="mb-0 text-sm"><?= $c['foot'] ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Charts -->
        <div class="row mt-2">
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-0">Booking per Bulan</h6>
                        <p class="text-sm text-secondary">12 bulan terakhir</p>
                        <canvas id="chartBooking" class="chart-canvas" height="180"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-0">Pendapatan per Bulan</h6>
                        <p class="text-sm text-secondary">Booking confirmed & completed</p>
                        <canvas id="chartRevenue" class="chart-canvas" height="180"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Terbaru -->
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Booking Terbaru</h6>
                        <a href="bookings_manage.php" class="btn btn-sm bg-gradient-dark ms-auto">Lihat Semua</a>
                    </div>
                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Kode</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">User</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Paket</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Tgl Travel</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($recent)): ?>
                                    <tr><td colspan="6" class="text-center py-4 text-secondary text-sm">Belum ada booking</td></tr>
                                <?php else: foreach ($recent as $bk):
                                    $badge = ['pending'=>'warning','confirmed'=>'success','cancelled'=>'danger','completed'=>'info'][$bk['status']] ?? 'secondary';
                                ?>
                                    <tr>
                                        <td class="ps-3"><span class="text-sm font-weight-bold"><?= htmlspecialchars($bk['booking_code']) ?></span></td>
                                        <td><span class="text-sm"><?= htmlspecialchars($bk['nama_lengkap'] ?: $bk['username']) ?></span></td>
                                        <td><span class="text-sm"><?= htmlspecialchars($bk['package_name']) ?></span></td>
                                        <td><span class="text-sm"><?= htmlspecialchars($bk['travel_date']) ?></span></td>
                                        <td><span class="text-sm font-weight-bold">$<?= number_format($bk['total_harga']) ?></span></td>
                                        <td><span class="badge badge-sm bg-gradient-<?= $badge ?>"><?= ucfirst($bk['status']) ?></span></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include '../includes/footer.php'; ?>
    </div>
</main>

<?php include '../includes/settings-panel.php'; ?>
<script src="../dist/js/core/popper.min.js"></script>
<script src="../dist/js/core/bootstrap.min.js"></script>
<script src="../dist/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../dist/js/plugins/smooth-scrollbar.min.js"></script>
<script src="../dist/js/plugins/chartjs.min.js"></script>
<script>
const LABELS  = <?= json_encode($chart_labels) ?>;
const BOOKING = <?= json_encode($chart_booking) ?>;
const REVENUE = <?= json_encode($chart_revenue) ?>;

new Chart(document.getElementById('chartBooking').getContext('2d'), {
    type: 'bar',
    data: { labels: LABELS, datasets: [{ label: 'Booking', backgroundColor: '#43A047', borderRadius: 4, borderSkipped: false, data: BOOKING, barThickness: 'flex' }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

new Chart(document.getElementById('chartRevenue').getContext('2d'), {
    type: 'line',
    data: { labels: LABELS, datasets: [{ label: 'Pendapatan ($)', borderColor: '#43A047', pointBackgroundColor: '#43A047', pointBorderColor: 'transparent', backgroundColor: 'rgba(67,160,71,0.08)', fill: true, tension: 0.4, borderWidth: 2, pointRadius: 3, data: REVENUE }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

if (navigator.platform.indexOf('Win') > -1 && document.querySelector('#sidenav-scrollbar')) {
    Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
}
</script>
<script async defer src="https://buttons.github.io/buttons.js"></script>
<script src="../dist/js/material-dashboard.min.js?v=3.2.0"></script>
</body>
</html>
