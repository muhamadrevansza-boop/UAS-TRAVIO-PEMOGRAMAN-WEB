<?php
$in_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$base = $in_pages ? '../' : '';
$page_title = isset($page_title) ? $page_title : 'Dashboard';
$breadcrumb_parent = isset($breadcrumb_parent) ? $breadcrumb_parent : 'Vacation';
?>
<link rel="stylesheet" href="<?= $base ?>dist/css/navbar.css">
<nav class="navbar navbar-main navbar-expand-lg px-0 mx-3 shadow-none border-radius-xl" id="navbarBlur" data-scroll="true">
    <div class="container-fluid py-1 px-3 d-flex align-items-center">

        <!-- Hamburger: di luar collapse agar selalu terlihat di mobile -->
        <button class="travio-hamburger" id="travioHamburger" type="button" aria-label="Toggle sidebar">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav aria-label="breadcrumb" class="flex-grow-1">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;"><?= htmlspecialchars($breadcrumb_parent) ?></a></li>
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><?= htmlspecialchars($page_title) ?></li>
            </ol>
        </nav>
        <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            <div class="input-group input-group-outline">
                <input type="text" class="form-control" placeholder="Search destinations..." onfocus="this.placeholder=''" onblur="this.placeholder='Search destinations...'">
            </div>
        </div>
        <ul class="navbar-nav d-flex flex-row align-items-center ms-auto gap-2">
            <li class="nav-item d-flex align-items-center">
                <a href="<?= $base ?>pages/profile.php" class="nav-link text-body p-0" title="Profile">
                    <i class="material-symbols-rounded">account_circle</i>
                </a>
            </li>
        </ul>

    </div>
</nav>

<!-- Overlay backdrop -->
<div class="travio-overlay" id="travioOverlay"></div>

<script src="../dist/js/navbar.js"></script>