<?php
$current  = basename($_SERVER['PHP_SELF']);
$in_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$base     = $in_pages ? '../' : '';
$role     = $_SESSION['role'] ?? 'user';

function nav_link($href, $icon, $label, $current_page)
{
    $active = (basename($href) === $current_page) ? ' active' : '';
    return "<a class=\"nav-link text-dark{$active}\" href=\"{$href}\">
        <i class=\"material-symbols-rounded opacity-5\">{$icon}</i>
        <span class=\"nav-link-text ms-1\">{$label}</span>
    </a>";
}
?>
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2 bg-white my-2" id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand px-4 py-3 m-0" href="<?= $base ?>index.php">
            <img src="<?= $base ?>dist/img/logo.png" class="navbar-brand-img" alt="Travio Logo">
            <span class="ms-1 text-sm text-dark"><b>TRAVIO</b></span>
            <style>
                @import url('https://fonts.googleapis.com/css2?family=Racing+Sans+One&display=swap');
                .navbar-brand .text-sm {
                    font-family: 'Racing Sans One', cursive;
                    font-style: normal;
                    font-weight: 400;
                }
            </style>
        </a>
    </div>
    <hr class="horizontal dark mt-0 mb-2">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">

        <?php if ($role === 'admin'): ?>
            <!-- ===== MENU ADMIN ===== -->
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Admin Panel</h6>
            </li>
            <li class="nav-item"><?= nav_link($base . 'pages/dashboard.php', 'dashboard', 'Dashboard Admin', $current) ?></li>
            <li class="nav-item"><?= nav_link($base . 'pages/destination.php', 'explore', 'Destination Admin', $current) ?></li>
            <li class="nav-item"><?= nav_link($base . 'pages/destinations_manage.php', 'edit', 'Manage Destination', $current) ?></li>
            <li class="nav-item"><?= nav_link($base . 'pages/bookings_manage.php', 'calendar_month', 'Manage Booking', $current) ?></li>
            <li class="nav-item"><?= nav_link($base . 'pages/refunds_manage.php', 'currency_exchange', 'Manage Refund', $current) ?></li>
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Account</h6>
            </li>
            <li class="nav-item"><?= nav_link($base . 'pages/profile.php', 'person', 'Profile Admin', $current) ?></li>

        <?php else: ?>
            <!-- ===== MENU USER ===== -->
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Main Menu</h6>
            </li>
            <li class="nav-item"><?= nav_link($base . 'index.php', 'dashboard', 'Dashboard', $current) ?></li>
            <li class="nav-item"><?= nav_link($base . 'pages/destination.php', 'explore', 'Destination', $current) ?></li>
            <li class="nav-item"><?= nav_link($base . 'pages/booking.php', 'note', 'Booking', $current) ?></li>
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Account</h6>
            </li>
            <li class="nav-item"><?= nav_link($base . 'pages/profile.php', 'person', 'Profile', $current) ?></li>

        <?php endif; ?>

        </ul>
    </div>
    <div class="sidenav-footer position-absolute w-100 bottom-0">
        <div class="mx-3">
            <a class="btn bg-gradient-dark w-100" href="<?= $base ?>logout.php">
                <i class="material-symbols-rounded me-1" style="font-size:16px;vertical-align:-3px">logout</i> Logout
            </a>
        </div>
    </div>
</aside>
