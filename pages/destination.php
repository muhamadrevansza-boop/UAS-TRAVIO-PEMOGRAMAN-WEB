<?php
require_once __DIR__ . '/../includes/auth.php';
// Accessible oleh admin dan user — tidak pakai requireAdmin/requireUser

$role = $_SESSION['role'] ?? 'user';

// ── Ambil semua destination dari tabel yang sama (satu sumber data) ───────────
$destinations = [];
$categories   = ['All'];
$result = mysqli_query($conn, "SELECT * FROM destinations ORDER BY rating DESC, name ASC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $destinations[] = $row;
        if (!in_array($row['category'], $categories, true)) {
            $categories[] = $row['category'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title>Travio | <?= $role === 'admin' ? 'Destination Admin' : 'Destination' ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900"/>
    <link href="../dist/css/nucleo-icons.css" rel="stylesheet"/>
    <link href="../dist/css/nucleo-svg.css" rel="stylesheet"/>
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link id="pagestyle" href="../dist/css/material-dashboard.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../dist/css/destination.css">
    <link rel="stylesheet" href="../dist/css/media.css">
</head>
<body class="g-sidenav-show bg-gray-100">
<?php include '../includes/sidebar.php'; ?>
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <?php include '../includes/navbar.php'; ?>
    <div class="container-fluid py-4">

        <!-- ── Tombol Manage (Admin only) ─────────────────────────────── -->
        <?php if ($role === 'admin'): ?>
        <div class="mb-3 d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0 font-weight-bolder">Destination Admin</h5>
                <p class="text-sm text-secondary mb-0">Data dari tabel destinations — perubahan langsung tampil ke User</p>
            </div>
            <a href="destination_form.php" class="btn bg-gradient-dark btn-sm">
                <i class="material-symbols-rounded me-1" style="font-size:16px;vertical-align:-3px">add</i> Tambah Destination
            </a>
        </div>
        <?php else: ?>
        <div class="mb-3">
            <h5 class="mb-0 font-weight-bolder">Jelajahi Destinasi</h5>
            <p class="text-sm text-secondary mb-0">Temukan destinasi impian Anda</p>
        </div>
        <?php endif; ?>

        <!-- ── Hero Banner ─────────────────────────────────────────────── -->
        <div class="dest-hero card shadow-sm mb-4">
            <div class="card-body p-5 text-white" style="position:relative;z-index:1">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <p class="text-white text-xs fw-semibold opacity-8 mb-1 text-uppercase letter-spacing-2">Explore the World</p>
                        <h2 class="text-white fw-bold mb-2">Find Your Next Adventure</h2>
                        <p class="text-white opacity-8 mb-4">Discover breathtaking destinations handpicked for every type of traveler.</p>
                        <div class="dest-search-wrap">
                            <i class="material-symbols-rounded dest-search-icon">search</i>
                            <input type="text" class="dest-search-input" id="destSearch" placeholder="Cari destinasi, negara...">
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-4 mt-md-0">
                        <div class="d-flex flex-column gap-2 align-items-md-end">
                            <div class="dest-stat-chip">🌍 <strong><?= count($destinations) ?></strong> Destinations</div>
                            <?php
                            $avg_rating = 0;
                            if (!empty($destinations)) {
                                $avg_rating = array_sum(array_column($destinations, 'rating')) / count($destinations);
                            }
                            ?>
                            <div class="dest-stat-chip">⭐ <strong><?= number_format($avg_rating, 1) ?></strong> Avg Rating</div>
                            <?php
                            $countries = array_unique(array_column($destinations, 'country'));
                            ?>
                            <div class="dest-stat-chip">✈️ <strong><?= count($countries) ?></strong> Countries</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Filter Kategori ─────────────────────────────────────────── -->
        <div class="d-flex gap-2 flex-wrap mb-4" id="categoryTabs">
            <?php foreach ($categories as $cat): ?>
            <button class="btn btn-sm category-tab <?= $cat === 'All' ? 'active-tab' : '' ?>"
                    data-cat="<?= htmlspecialchars($cat) ?>" onclick="filterCategory(this)">
                <?= htmlspecialchars($cat) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- ── Grid Destination ────────────────────────────────────────── -->
        <div class="row g-4 mb-4" id="destinationsGrid">
            <?php if (empty($destinations)): ?>
            <div class="col-12 text-center py-5">
                <i class="material-symbols-rounded d-block mb-2" style="font-size:48px;color:#ccc">explore_off</i>
                <h6 class="text-secondary">Belum ada destination</h6>
                <?php if ($role === 'admin'): ?>
                <a href="destination_form.php" class="btn bg-gradient-dark btn-sm mt-2">Tambah Destination Pertama</a>
                <?php endif; ?>
            </div>
            <?php else: foreach ($destinations as $d): ?>
            <div class="col-lg-3 col-md-6 dest-card-wrap"
                 data-name="<?= htmlspecialchars(strtolower($d['name'])) ?>"
                 data-country="<?= htmlspecialchars(strtolower($d['country'])) ?>"
                 data-category="<?= htmlspecialchars($d['category']) ?>">
                <div class="card dest-card h-100 shadow-sm">
                    <div class="dest-img-wrap">
                        <img src="../dist/img/<?= htmlspecialchars($d['img']) ?>"
                             alt="<?= htmlspecialchars($d['name']) ?>"
                             onerror="this.src='../dist/img/bali.jpg'">
                        <div class="dest-overlay">
                            <button class="dest-detail-btn" onclick='openDetail(<?= json_encode($d) ?>)'>
                                <i class="material-symbols-rounded">open_in_new</i> Detail
                            </button>
                        </div>
                        <span class="dest-category-badge"><?= htmlspecialchars($d['category']) ?></span>
                        <?php if ($role === 'admin'): ?>
                        <div style="position:absolute;top:8px;right:8px;display:flex;gap:4px;">
                            <a href="destination_form.php?edit=<?= htmlspecialchars($d['id']) ?>"
                               class="btn btn-xs btn-warning py-1 px-2" style="font-size:11px;border-radius:6px;" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form method="POST" action="../scripts/destination_delete.php"
                                  onsubmit="return confirm('Hapus destinasi <?= htmlspecialchars(addslashes($d['name'])) ?>?')"
                                  style="display:inline">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($d['id']) ?>">
                                <button type="submit" class="btn btn-xs btn-danger py-1 px-2"
                                        style="font-size:11px;border-radius:6px;" title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body pt-3 pb-2">
                        <div class="d-flex align-items-center mb-1">
                            <img src="../dist/img/icons/flags/icon/<?= htmlspecialchars($d['flag']) ?>"
                                 alt="flag" height="14" class="me-1"
                                 onerror="this.style.display='none'">
                            <span class="text-xs text-secondary"><?= htmlspecialchars($d['country']) ?></span>
                            <span class="ms-auto text-xs fw-bold text-warning">
                                <i class="bi bi-star-fill"></i> <?= number_format((float)$d['rating'], 1) ?>
                            </span>
                        </div>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($d['name']) ?></h6>
                        <p class="text-xs text-secondary mb-2 dest-desc"><?= htmlspecialchars($d['description']) ?></p>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-xs text-secondary">From </span>
                                <span class="fw-bold text-dark text-sm">$<?= number_format($d['price']) ?></span>
                            </div>
                            <span class="text-xs text-secondary">
                                <i class="bi bi-clock me-1"></i><?= htmlspecialchars($d['duration']) ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-footer pt-0 pb-3">
                        <?php if ($role === 'admin'): ?>
                        <a href="destinations_manage.php" class="btn bg-gradient-dark btn-sm w-100">
                            <i class="material-symbols-rounded me-1" style="font-size:14px;vertical-align:-2px">list</i>
                            Kelola Destination
                        </a>
                        <?php else: ?>
                        <a href="booking.php" class="btn bg-gradient-dark btn-sm w-100">
                            <i class="material-symbols-rounded me-1" style="font-size:14px;vertical-align:-2px">note_add</i>
                            Pesan Sekarang
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>

        <!-- No results -->
        <div class="d-none text-center py-5" id="noResults">
            <i class="material-symbols-rounded d-block mb-2" style="font-size:48px;color:#ccc">search_off</i>
            <h6 class="text-secondary">Tidak ada hasil</h6>
            <p class="text-xs text-secondary">Coba kata kunci atau kategori lain.</p>
        </div>
    </div>

    <!-- Modal Detail -->
    <div class="modal fade" id="destModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-0" id="destModalBody"></div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</main>

<?php include '../includes/settings-panel.php'; ?>
<script src="../dist/js/core/popper.min.js"></script>
<script src="../dist/js/core/bootstrap.min.js"></script>
<script src="../dist/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../dist/js/plugins/smooth-scrollbar.min.js"></script>
<script>
if (navigator.platform.indexOf('Win') > -1 && document.querySelector('#sidenav-scrollbar')) {
    Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
}
</script>
<script async defer src="https://buttons.github.io/buttons.js"></script>
<script src="../dist/js/material-dashboard.min.js?v=3.2.0"></script>
<script src="../dist/js/destination.js"></script>
</body>
</html>
