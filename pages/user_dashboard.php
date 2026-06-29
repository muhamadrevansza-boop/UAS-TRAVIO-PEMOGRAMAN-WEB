<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

$user_id      = (int)$_SESSION['user_id'];
$nama_lengkap = $_SESSION['nama_lengkap'] ?? $_SESSION['username'];

// ── Data untuk dashboard user — semua dari DB ─────────────────────────────────
// 4 destinasi terpopuler (rating tertinggi)
$dest_res = mysqli_query($conn, "SELECT * FROM destinations ORDER BY rating DESC LIMIT 4");
$dest_list = [];
while ($d = mysqli_fetch_assoc($dest_res)) $dest_list[] = $d;

// 4 paket wisata
$pkg_res = mysqli_query($conn, "SELECT * FROM packages ORDER BY rating DESC LIMIT 4");
$pkg_list = [];
while ($p = mysqli_fetch_assoc($pkg_res)) $pkg_list[] = $p;

// Total booking milik user ini
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings WHERE user_id = $user_id");
$total_booking_user = (int)(mysqli_fetch_assoc($r)['c'] ?? 0);

// Negara unik tersedia
$country_res = mysqli_query($conn, "SELECT DISTINCT country FROM destinations ORDER BY country");
$countries = [];
while ($c = mysqli_fetch_assoc($country_res)) $countries[] = $c['country'];

// 2 destinasi featured (rating tertinggi)
$feat_res = mysqli_query($conn, "SELECT * FROM destinations ORDER BY rating DESC LIMIT 2");
$featured = [];
while ($f = mysqli_fetch_assoc($feat_res)) $featured[] = $f;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="../dist/img/apple-icon.png">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title>Travio | Dashboard</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900"/>
    <link href="../dist/css/nucleo-icons.css" rel="stylesheet"/>
    <link href="../dist/css/nucleo-svg.css" rel="stylesheet"/>
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link id="pagestyle" href="../dist/css/material-dashboard.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../dist/css/media.css">
</head>
<body class="g-sidenav-show bg-gray-100">
<?php include '../includes/sidebar.php'; ?>
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <?php include '../includes/navbar.php'; ?>
    <div class="container-fluid py-2">

        <div class="row">
            <div class="ms-3">
                <h3 class="mb-0 h4 font-weight-bolder">Welcome, <?= htmlspecialchars($nama_lengkap) ?> 👋</h3>
                <p class="mb-4">Click, Explore, Vacation</p>
            </div>
        </div>

        <header>
            <div class="content">
                <div class="cont_bx">
                    <h1>The Right Destination for You and Your Family</h1>
                    <p>Temukan perjalanan impian Anda bersama Travio</p>
                </div>
                <div class="trip_bx">
                    <div class="travel_bx">
                        <h4>Countries to Travel</h4>
                        <div class="cards">
                            <?php foreach ($dest_list as $d): ?>
                            <div class="card">
                                <h3><?= htmlspecialchars(strtoupper($d['country'])) ?>
                                    <img src="../dist/img/icons/flags/icon/<?= htmlspecialchars($d['flag']) ?>"
                                         alt="flag" onerror="this.style.display='none'">
                                </h3>
                                <img src="../dist/img/<?= htmlspecialchars($d['img']) ?>"
                                     alt="<?= htmlspecialchars($d['name']) ?>"
                                     onerror="this.src='../dist/img/bali.jpg'">
                                <div class="btn_city">
                                    <a href="destination.php">Read Now</a>
                                    <h5><?= htmlspecialchars(explode(',', $d['name'])[0]) ?><br>
                                        <span>$<?= number_format($d['price']) ?></span>
                                    </h5>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="offers">
            <h1>Best Tour Packages for You</h1>
            <p>Choose Your Next Destination</p>
            <div class="cards">
                <?php foreach ($pkg_list as $pkg): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($pkg['name']) ?></h3>
                    <div class="img_text">
                        <img src="../dist/img/<?= htmlspecialchars($pkg['img']) ?>"
                             alt="<?= htmlspecialchars($pkg['name']) ?>"
                             onerror="this.src='../dist/img/bali.jpg'">
                        <h4>Includes: <?= htmlspecialchars($pkg['includes']) ?></h4>
                    </div>
                    <div class="cont_bx">
                        <div class="price">
                            <div class="heart_chat">
                                <i class="bi bi-suit-heart-fill"><span><?= number_format($pkg['seats'] * 60) ?></span></i>
                                <i class="bi bi-chat-fill"><span><?= number_format($pkg['seats'] * 4) ?></span></i>
                            </div>
                            <div class="info_price">
                                <a href="destination.php">More Info</a>
                                <h4>$<?= number_format($pkg['price']) ?></h4>
                            </div>
                        </div>
                        <div class="days"><?= (int)$pkg['days'] ?> Days<br><?= htmlspecialchars($pkg['location']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="destination">
            <div class="des_bx">
                <h4>Our Destinations</h4>
                <p>Pilih destinasi berikutnya dan biarkan kami mengurus semua perjalanan Anda.</p>
                <ul>
                    <?php foreach (array_slice($countries, 0, 6) as $ctry): ?>
                    <li><?= htmlspecialchars($ctry) ?></li>
                    <?php endforeach; ?>
                </ul>
                <h6>Package Includes: Airfare, Hotel, Breakfast, Tours, Airport Transfer, Transportation</h6>
                <a href="destination.php" class="btn bg-gradient-dark text-white px-4 py-2 mt-2">EXPLORE DESTINATIONS</a>
            </div>
            <div class="img_bx">
                <img src="../dist/img/plane.jpg" alt="Airplane" onerror="this.style.display='none'">
                <?php foreach ($featured as $f): ?>
                <div class="msg">
                    <img src="../dist/img/icons/flags/icon/<?= htmlspecialchars($f['flag']) ?>"
                         alt="<?= htmlspecialchars($f['country']) ?>"
                         onerror="this.style.display='none'">
                    <div class="cont">
                        <h4><?= htmlspecialchars($f['country']) ?> — ⭐ <?= number_format((float)$f['rating'], 1) ?></h4>
                        <p class="text-xs" style="color:#fff;opacity:.8;margin:0">$<?= number_format($f['price']) ?> / person</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

    <footer class="footer py-4">
        <h2>Subscribe &amp; <br>Get Special Discounts</h2>
        <p>Dapatkan update destinasi, penawaran eksklusif, dan diskon langsung ke email Anda.</p>
        <div class="input">
            <input type="email" id="footerEmail" placeholder="Enter Your Email Address">
            <button onclick="subscribeEmail()">Subscribe</button>
        </div>
        <ul>
            <li>9,236<br><h6>Years Serving Travel</h6></li>
            <li>4,353<br><h6>Global Partnerships</h6></li>
            <li>6,544<br><h6>Industry Awards</h6></li>
            <li>5,674<br><h6>Happy Travelers</h6></li>
        </ul>
    </footer>

    <?php include '../includes/footer.php'; ?>
</main>

<?php include '../includes/settings-panel.php'; ?>
<script src="../dist/js/core/popper.min.js"></script>
<script src="../dist/js/core/bootstrap.min.js"></script>
<script src="../dist/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../dist/js/plugins/smooth-scrollbar.min.js"></script>
<script>
function subscribeEmail() {
    const email = document.getElementById('footerEmail').value.trim();
    if (email) alert('Terima kasih! Email ' + email + ' telah terdaftar.');
}
if (navigator.platform.indexOf('Win') > -1 && document.querySelector('#sidenav-scrollbar')) {
    Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
}
</script>
<script async defer src="https://buttons.github.io/buttons.js"></script>
<script src="../dist/js/material-dashboard.min.js?v=3.2.0"></script>
</body>
</html>
