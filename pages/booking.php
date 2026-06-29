<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser(); // Halaman booking hanya untuk user

$uid          = (int)$_SESSION['user_id'];
$nama_sesi    = $_SESSION['nama_lengkap'] ?? $_SESSION['username'];

// ── Flash message ─────────────────────────────────────────────────────────────
$flash_ok  = $_GET['ok']  ?? '';
$flash_err = $_GET['err'] ?? '';

// ── Packages dari DB (bukan hardcoded) ───────────────────────────────────────
$packages = [];
$pkg_res  = mysqli_query($conn, "SELECT * FROM packages ORDER BY rating DESC");
if ($pkg_res) while ($p = mysqli_fetch_assoc($pkg_res)) $packages[] = $p;

// ── Kumpulkan lokasi unik untuk filter ───────────────────────────────────────
$locations = array_unique(array_map(function($p) {
    return explode(',', $p['location'])[1] ?? $p['location'];
}, $packages));

// ── Pre-select package dari query string (dari tombol Pesan Sekarang) ─────────
$preselect_pkg = trim($_GET['pkg'] ?? '');

// ── Riwayat booking milik user ini saja ──────────────────────────────────────
$my_bookings = [];
$bq = mysqli_query($conn,
    "SELECT b.id, b.booking_code, b.travel_date, b.jumlah_tamu, b.total_harga,
            b.status, b.catatan_khusus, b.nama_pemesan, b.bukti_pembayaran,
            b.created_at, b.updated_at,
            p.name AS package_name, p.img AS package_img, p.location, p.days
     FROM bookings b
     JOIN packages p ON p.id = b.package_id
     WHERE b.user_id = $uid
     ORDER BY b.created_at DESC"
);
if ($bq) while ($row = mysqli_fetch_assoc($bq)) $my_bookings[] = $row;

$total_my = count($my_bookings);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title>Travio | Booking</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900"/>
    <link href="../dist/css/nucleo-icons.css" rel="stylesheet"/>
    <link href="../dist/css/nucleo-svg.css" rel="stylesheet"/>
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link id="pagestyle" href="../dist/css/material-dashboard.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../dist/css/booking.css">
    <link rel="stylesheet" href="../dist/css/media.css">
    <style>
        .flash-ok  { background:#e8f5e9; color:#2e7d32; border:1px solid #c8e6c9; border-radius:10px; padding:10px 16px; margin-bottom:14px; font-size:13px; font-weight:500; }
        .flash-err { background:#ffebee; color:#c62828; border:1px solid #ffcdd2; border-radius:10px; padding:10px 16px; margin-bottom:14px; font-size:13px; font-weight:500; }
        .bukti-thumb { width:48px; height:48px; object-fit:cover; border-radius:6px; cursor:pointer; border:1px solid #dee2e6; }
        .bukti-pdf-icon { width:48px; height:48px; display:flex; align-items:center; justify-content:center; background:#fff3e0; border-radius:6px; color:#e65100; font-size:24px; }
        .file-upload-area { border:2px dashed #dee2e6; border-radius:10px; padding:20px; text-align:center; cursor:pointer; transition:border-color .2s; background:#fafafa; }
        .file-upload-area:hover, .file-upload-area.drag-over { border-color:#344767; background:#f0f2f8; }
        .file-upload-area input[type=file] { display:none; }
        .pkg-preselected { border:2px solid #344767 !important; }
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

        <!-- ── Hero ─────────────────────────────────────────────────────── -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="booking-hero card shadow-sm text-white">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-7">
                                <h3 class="text-white fw-bold mb-1">Book Your Dream Trip</h3>
                                <p class="text-white opacity-8 mb-0">Hi <?= htmlspecialchars($nama_sesi) ?>! Pilih paket dan lengkapi detail booking Anda.</p>
                            </div>
                            <div class="col-md-5 text-md-end">
                                <div class="booking-stats d-flex gap-3 justify-content-md-end">
                                    <div class="stat-box text-center">
                                        <h4 class="text-white fw-bold mb-0"><?= count($packages) ?></h4>
                                        <p class="text-white text-xs opacity-7 mb-0">Packages</p>
                                    </div>
                                    <div class="stat-box text-center">
                                        <h4 class="text-white fw-bold mb-0"><?= $total_my ?></h4>
                                        <p class="text-white text-xs opacity-7 mb-0">My Bookings</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Filter & Search ──────────────────────────────────────────── -->
        <div class="card shadow-sm mb-4">
            <div class="card-body py-3">
                <div class="row align-items-center g-2">
                    <div class="col-md-5">
                        <input type="text" class="form-control form-control-sm" id="searchInput" placeholder="Cari nama paket...">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select form-select-sm" id="sortSelect">
                            <option value="default">Sort: Default</option>
                            <option value="price-asc">Harga: Termurah</option>
                            <option value="price-desc">Harga: Termahal</option>
                            <option value="rating">Rating Tertinggi</option>
                            <option value="days-asc">Durasi Terpendek</option>
                        </select>
                    </div>
                    <div class="col-md-2 text-end">
                        <button class="btn bg-gradient-dark btn-sm px-3" id="clearFilters">
                            <i class="material-symbols-rounded me-1" style="font-size:14px;vertical-align:-2px">refresh</i>Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Package Grid dari DB ─────────────────────────────────────── -->
        <div class="row g-4 mb-4" id="packagesContainer">
            <?php foreach ($packages as $pkg): ?>
            <div class="col-lg-4 col-md-6 package-card-wrap"
                 data-name="<?= htmlspecialchars(strtolower($pkg['name'])) ?>"
                 data-location="<?= htmlspecialchars($pkg['location']) ?>"
                 data-price="<?= (int)$pkg['price'] ?>"
                 data-days="<?= (int)$pkg['days'] ?>"
                 data-rating="<?= (float)$pkg['rating'] ?>">
                <div class="card shadow-sm booking-pkg-card h-100 <?= $preselect_pkg === $pkg['id'] ? 'pkg-preselected' : '' ?>"
                     id="pkg-<?= htmlspecialchars($pkg['id']) ?>">
                    <div class="pkg-img-wrap">
                        <img src="../dist/img/<?= htmlspecialchars($pkg['img']) ?>"
                             alt="<?= htmlspecialchars($pkg['name']) ?>"
                             onerror="this.src='../dist/img/bali.jpg'">
                        <span class="pkg-days-badge"><?= (int)$pkg['days'] ?> Days</span>
                        <?php if ((int)$pkg['seats'] <= 8): ?>
                        <span class="pkg-seats-badge">Tersisa <?= (int)$pkg['seats'] ?> kursi!</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <img src="../dist/img/icons/flags/icon/<?= htmlspecialchars($pkg['flag']) ?>"
                                 alt="flag" height="16" class="me-2"
                                 onerror="this.style.display='none'">
                            <span class="text-xs text-secondary"><?= htmlspecialchars($pkg['location']) ?></span>
                            <span class="ms-auto text-xs text-warning fw-bold">
                                <i class="bi bi-star-fill me-1"></i><?= number_format((float)$pkg['rating'], 1) ?>
                            </span>
                        </div>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($pkg['name']) ?></h6>
                        <p class="text-xs text-secondary mb-3">
                            Includes: <?= htmlspecialchars($pkg['includes']) ?></p>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-xs text-secondary">From</span>
                                <h5 class="mb-0 fw-bold text-dark">$<?= number_format((int)$pkg['price']) ?></h5>
                                <span class="text-xs text-secondary">per person</span>
                            </div>
                            <button class="btn bg-gradient-dark btn-sm px-3"
                                    onclick="openBookingModal('<?= htmlspecialchars($pkg['id']) ?>','<?= htmlspecialchars(addslashes($pkg['name'])) ?>',<?= (int)$pkg['price'] ?>)">
                                Book Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($packages)): ?>
            <div class="col-12 text-center py-5 text-secondary">
                <i class="material-symbols-rounded d-block mb-2" style="font-size:48px;color:#ccc">travel_explore</i>
                Belum ada paket tersedia.
            </div>
            <?php endif; ?>
        </div>

        <!-- ── My Bookings Table ─────────────────────────────────────────── -->
        <div class="card shadow-sm">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="material-symbols-rounded me-2 text-dark" style="font-size:18px;vertical-align:-4px">receipt_long</i>My Bookings</h6>
                <span class="badge bg-gradient-dark"><?= $total_my ?> booking</span>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">Kode</th>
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
                        <?php if (empty($my_bookings)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-xs text-secondary py-4">
                                    <i class="material-symbols-rounded d-block mb-2" style="font-size:32px;color:#ccc">luggage</i>
                                    Belum ada booking. Pilih paket di atas untuk mulai!
                                </td>
                            </tr>
                        <?php else: foreach ($my_bookings as $bk):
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
                                    <span class="text-xs font-weight-bold"><?= htmlspecialchars($bk['package_name']) ?></span><br>
                                    <span class="text-xxs text-secondary"><?= htmlspecialchars($bk['location']) ?></span>
                                </td>
                                <td><span class="text-xs"><?= htmlspecialchars($bk['travel_date']) ?></span></td>
                                <td><span class="text-xs"><?= (int)$bk['jumlah_tamu'] ?></span></td>
                                <td><span class="text-xs font-weight-bold">$<?= number_format((int)$bk['total_harga']) ?></span></td>
                                <td>
                                    <?php if ($bk['bukti_pembayaran']): ?>
                                        <?php if ($is_pdf): ?>
                                        <div class="bukti-pdf-icon" title="Lihat PDF"
                                             onclick="window.open('../dist/img/payments/<?= htmlspecialchars($bk['bukti_pembayaran']) ?>')">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                        </div>
                                        <?php else: ?>
                                        <img src="../dist/img/payments/<?= htmlspecialchars($bk['bukti_pembayaran']) ?>"
                                             alt="Bukti" class="bukti-thumb"
                                             onclick="viewBukti('../dist/img/payments/<?= htmlspecialchars($bk['bukti_pembayaran']) ?>')"
                                             onerror="this.parentNode.innerHTML='<span class=text-xxs text-secondary>File tidak ada</span>'">
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-xxs text-secondary">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-sm bg-gradient-<?= $badge ?>"><?= ucfirst($bk['status']) ?></span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                    <?php if ($bk['status'] === 'pending'): ?>
                                        <button class="btn btn-xs btn-outline-warning py-1 px-2" style="font-size:11px;border-radius:6px"
                                                onclick="openEditModal(<?= htmlspecialchars(json_encode($bk)) ?>)">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                    <?php endif; ?>
                                    <?php if (in_array($bk['status'], ['pending','confirmed'])): ?>
                                        <form method="POST" action="../scripts/booking_cancel.php" style="display:inline"
                                              onsubmit="return confirm('Batalkan booking <?= htmlspecialchars($bk['booking_code']) ?>? Refund akan diproses otomatis.')">
                                            <input type="hidden" name="id" value="<?= (int)$bk['id'] ?>">
                                            <button type="submit" class="btn btn-xs btn-outline-danger py-1 px-2" style="font-size:11px;border-radius:6px">
                                                <i class="bi bi-x-circle-fill"></i> Cancel
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($bk['status'] === 'cancelled'): ?>
                                        <span class="text-xxs text-secondary">Refund diproses</span>
                                    <?php endif; ?>
                                    <?php if ($bk['status'] === 'completed'): ?>
                                        <span class="text-xxs text-success">Selesai</span>
                                    <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <?php include '../includes/footer.php'; ?>
</main>

<?php include '../includes/settings-panel.php'; ?>

<!-- ── Modal: Create Booking ─────────────────────────────────────────────── -->
<div class="modal fade" id="bookingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Complete Your Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../scripts/booking_create.php" enctype="multipart/form-data" id="formBooking">
                <div class="modal-body">
                    <input type="hidden" name="package_id" id="modalPkgId">
                    <!-- Summary -->
                    <div class="p-3 rounded mb-3" style="background:#f8f9fa">
                        <p class="text-xs text-secondary mb-1">Paket Dipilih</p>
                        <h6 class="fw-bold mb-0" id="modalPackageName">–</h6>
                        <span class="text-xs text-secondary">Base price: </span>
                        <span class="text-sm fw-bold" id="modalBasePrice">–</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Nama Pemesan</label>
                            <input type="text" name="nama_pemesan" class="form-control form-control-sm"
                                   id="bookingName" placeholder="Nama lengkap sesuai KTP"
                                   value="<?= htmlspecialchars($_SESSION['nama_lengkap'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Tanggal Perjalanan</label>
                            <input type="date" name="travel_date" class="form-control form-control-sm"
                                   id="bookingDate" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Jumlah Tamu</label>
                            <select name="jumlah_tamu" class="form-select form-select-sm"
                                    id="bookingGuests" onchange="updateTotal()">
                                <?php for ($i=1; $i<=10; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> Tamu</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Catatan Khusus <span class="text-secondary fw-normal">(opsional)</span></label>
                            <textarea name="catatan_khusus" class="form-control form-control-sm" rows="2"
                                      placeholder="Kursi roda, makanan vegetarian, dll."></textarea>
                        </div>
                        <!-- Upload Bukti Pembayaran -->
                        <div class="col-12">
                            <label class="form-label text-xs fw-semibold text-uppercase text-secondary">
                                Bukti Pembayaran <span class="text-danger">*</span>
                            </label>
                            <div class="file-upload-area" id="dropZone"
                                 onclick="document.getElementById('buktiInput').click()"
                                 ondragover="event.preventDefault();this.classList.add('drag-over')"
                                 ondragleave="this.classList.remove('drag-over')"
                                 ondrop="handleDrop(event)">
                                <input type="file" name="bukti_pembayaran" id="buktiInput"
                                       accept="image/*,.pdf" required onchange="previewBukti(this)">
                                <div id="dropZoneContent">
                                    <i class="material-symbols-rounded d-block mb-1" style="font-size:32px;color:#adb5bd">upload_file</i>
                                    <p class="text-sm text-secondary mb-0">Klik atau drag & drop file di sini</p>
                                    <p class="text-xs text-secondary mb-0">JPG, PNG, PDF — Maks. 5MB</p>
                                </div>
                                <div id="previewWrap" style="display:none" class="mt-2">
                                    <img id="previewImg" src="" alt="" style="max-height:100px;border-radius:6px;">
                                    <p class="text-xs text-secondary mt-1 mb-0" id="previewName"></p>
                                </div>
                            </div>
                        </div>
                        <!-- Total -->
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center p-3 rounded" style="background:#f8f9fa">
                                <span class="fw-semibold">Total Harga</span>
                                <h5 class="mb-0 fw-bold text-dark" id="modalTotal">$0</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn bg-gradient-dark btn-sm px-4" id="btnConfirm">
                        <i class="bi bi-check-circle me-1"></i> Konfirmasi Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ── Modal: Edit Booking (hanya pending) ──────────────────────────────── -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../scripts/booking_update.php">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <div class="mb-3 p-2 rounded" style="background:#fff3cd;font-size:12px">
                        <i class="bi bi-info-circle me-1"></i> Edit hanya tersedia saat status masih <strong>Pending</strong>.
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Kode Booking</label>
                        <input type="text" class="form-control form-control-sm" id="editCode" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" class="form-control form-control-sm" id="editNama" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Tanggal Perjalanan</label>
                            <input type="date" name="travel_date" class="form-control form-control-sm" id="editDate" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Jumlah Tamu</label>
                            <select name="jumlah_tamu" class="form-select form-select-sm" id="editGuests">
                                <?php for ($i=1; $i<=10; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> Tamu</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Catatan Khusus</label>
                        <textarea name="catatan_khusus" class="form-control form-control-sm" id="editCatatan" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn bg-gradient-dark btn-sm px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ── Modal: Preview Bukti ─────────────────────────────────────────────── -->
<div class="modal fade" id="buktiModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title">Bukti Pembayaran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-2">
                <img id="buktiPreviewLarge" src="" alt="Bukti" style="max-width:100%;border-radius:8px;">
            </div>
        </div>
    </div>
</div>

<script src="../dist/js/core/popper.min.js"></script>
<script src="../dist/js/core/bootstrap.min.js"></script>
<script src="../dist/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../dist/js/plugins/smooth-scrollbar.min.js"></script>
<script>
if (navigator.platform.indexOf('Win') > -1 && document.querySelector('#sidenav-scrollbar')) {
    Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
}

// ── State paket yang dipilih ───────────────────────────────────────────────────
let currentPkg = { id: '', price: 0 };

function openBookingModal(pkgId, pkgName, pkgPrice) {
    currentPkg = { id: pkgId, price: pkgPrice };
    document.getElementById('modalPkgId').value  = pkgId;
    document.getElementById('modalPackageName').textContent = pkgName;
    document.getElementById('modalBasePrice').textContent   = '$' + pkgPrice.toLocaleString();
    document.getElementById('bookingGuests').value = '1';
    document.getElementById('modalTotal').textContent = '$' + pkgPrice.toLocaleString();
    // Reset upload area
    document.getElementById('buktiInput').value = '';
    document.getElementById('previewWrap').style.display = 'none';
    document.getElementById('dropZoneContent').style.display = 'block';
    new bootstrap.Modal(document.getElementById('bookingModal')).show();
}

function updateTotal() {
    const guests = parseInt(document.getElementById('bookingGuests').value) || 1;
    const total  = currentPkg.price * guests;
    document.getElementById('modalTotal').textContent = '$' + total.toLocaleString();
}

// ── Preview bukti pembayaran ──────────────────────────────────────────────────
function previewBukti(input) {
    if (!input.files[0]) return;
    const file = input.files[0];
    document.getElementById('previewName').textContent = file.name + ' (' + (file.size/1024).toFixed(1) + ' KB)';
    document.getElementById('dropZoneContent').style.display = 'none';
    document.getElementById('previewWrap').style.display = 'block';
    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => { document.getElementById('previewImg').src = e.target.result; };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('previewImg').src = '';
        document.getElementById('previewName').textContent = '📄 ' + file.name;
    }
}

function handleDrop(e) {
    e.preventDefault();
    document.getElementById('dropZone').classList.remove('drag-over');
    const dt = new DataTransfer();
    dt.items.add(e.dataTransfer.files[0]);
    document.getElementById('buktiInput').files = dt.files;
    previewBukti(document.getElementById('buktiInput'));
}

// ── Preview bukti dari tabel ──────────────────────────────────────────────────
function viewBukti(src) {
    document.getElementById('buktiPreviewLarge').src = src;
    new bootstrap.Modal(document.getElementById('buktiModal')).show();
}

// ── Edit booking ──────────────────────────────────────────────────────────────
function openEditModal(data) {
    document.getElementById('editId').value        = data.id;
    document.getElementById('editCode').value      = data.booking_code;
    document.getElementById('editNama').value      = data.nama_pemesan;
    document.getElementById('editDate').value      = data.travel_date;
    document.getElementById('editGuests').value    = data.jumlah_tamu;
    document.getElementById('editCatatan').value   = data.catatan_khusus || '';
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

// ── Search & sort packages ────────────────────────────────────────────────────
document.getElementById('searchInput')?.addEventListener('input', filterPackages);
document.getElementById('sortSelect')?.addEventListener('change', filterPackages);
document.getElementById('clearFilters')?.addEventListener('click', () => {
    document.getElementById('searchInput').value = '';
    document.getElementById('sortSelect').value  = 'default';
    filterPackages();
});

function filterPackages() {
    const q    = document.getElementById('searchInput').value.toLowerCase();
    const sort = document.getElementById('sortSelect').value;
    const container = document.getElementById('packagesContainer');
    let cards = Array.from(container.querySelectorAll('.package-card-wrap'));

    cards.forEach(c => {
        const name = c.dataset.name || '';
        c.style.display = name.includes(q) ? '' : 'none';
    });

    const visible = cards.filter(c => c.style.display !== 'none');
    visible.sort((a, b) => {
        if (sort === 'price-asc')  return +a.dataset.price - +b.dataset.price;
        if (sort === 'price-desc') return +b.dataset.price - +a.dataset.price;
        if (sort === 'rating')     return +b.dataset.rating - +a.dataset.rating;
        if (sort === 'days-asc')   return +a.dataset.days - +b.dataset.days;
        return 0;
    });
    visible.forEach(c => container.appendChild(c));
}

// ── Auto-hide flash ───────────────────────────────────────────────────────────
document.querySelectorAll('.flash-ok,.flash-err').forEach(el => {
    setTimeout(() => el.style.transition='opacity .5s', 3500);
    setTimeout(() => el.style.opacity='0', 4000);
    setTimeout(() => el.style.display='none', 4500);
});

// ── Auto-open modal jika ada pkg di URL ──────────────────────────────────────
const preselectId = '<?= htmlspecialchars(addslashes($preselect_pkg)) ?>';
if (preselectId) {
    window.addEventListener('DOMContentLoaded', () => {
        const pkgCard = document.getElementById('pkg-' + preselectId);
        if (pkgCard) {
            pkgCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => pkgCard.querySelector('button')?.click(), 600);
        }
    });
}
</script>
<script async defer src="https://buttons.github.io/buttons.js"></script>
<script src="../dist/js/material-dashboard.min.js?v=3.2.0"></script>
</body>
</html>
