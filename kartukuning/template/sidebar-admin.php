<?php

$current_page = basename($_SERVER['PHP_SELF']);

?>

<div class="sidebar">

    <!-- Logo -->

    <div class="sidebar-logo">

        <div class="logo-icon">
            <i class="fa-solid fa-id-card"></i>
        </div>

        <div class="logo-text">

            <h2>AK-1</h2>

            <span>Dashboard Admin</span>

        </div>

    </div>

    <!-- User -->

    <div class="sidebar-user">

        <div class="user-avatar">

            <i class="fa-solid fa-user"></i>

        </div>

        <div>

            <h5><?= $_SESSION['nama']; ?></h5>

            <span><?= ucfirst($_SESSION['role']); ?></span>

        </div>

    </div>

    <!-- Menu -->

    <ul class="sidebar-menu">

        <li>

            <a href="<?= BASE_URL ?>admin/dashboard.php"
               class="<?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>">

                <i class="fa-solid fa-house"></i>

                <span>Dashboard</span>

            </a>

        </li>

        <li>

            <a href="<?= BASE_URL ?>admin/data-pemohon.php"
               class="<?= ($current_page == 'data-pemohon.php') ? 'active' : ''; ?>">

                <i class="fa-solid fa-users"></i>

                <span>Data Pemohon</span>

            </a>

        </li>

        <li>

            <a href="<?= BASE_URL ?>admin/verifikasi.php"
               class="<?= ($current_page == 'verifikasi.php') ? 'active' : ''; ?>">

                <i class="fa-solid fa-file-circle-check"></i>

                <span>Verifikasi</span>

            </a>

        </li>

        <li>

            <a href="<?= BASE_URL ?>admin/lowongan.php"
               class="<?= ($current_page == 'lowongan.php') ? 'active' : ''; ?>">

                <i class="fa-solid fa-briefcase"></i>

                <span>Lowongan</span>

            </a>

        </li>

        <li>

            <a href="<?= BASE_URL ?>admin/data-ak1.php"
               class="<?= ($current_page == 'data-ak1.php') ? 'active' : ''; ?>">

                <i class="fa-solid fa-id-card"></i>

                <span>Data AK-1</span>

            </a>

        </li>

        <li>

            <a href="<?= BASE_URL ?>admin/laporan.php"
               class="<?= ($current_page == 'laporan.php') ? 'active' : ''; ?>">

                <i class="fa-solid fa-chart-column"></i>

                <span>Laporan</span>

            </a>

        </li>

    </ul>

    <!-- Logout -->

    <div class="sidebar-footer">

        <a href="<?= BASE_URL ?>auth/logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>Logout</span>

        </a>

    </div>

</div>