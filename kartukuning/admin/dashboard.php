<?php

$title = "Dashboard Admin";

require_once "../layout/header.php";
require_once "../config/function.php";

cekRole("admin");

require_once "../layout/sidebar_admin.php";

?>

<div class="main-content">

    <?php require_once "../layout/navbar.php"; ?>

    <div class="page-content">

        <div class="page-header">

            <h2>
                Halo, <?= $_SESSION['nama']; ?> 👋
            </h2>

            <p>
                Selamat datang di Sistem Informasi Pelayanan Pembuatan
                Kartu AK-1 Dinas Tenaga Kerja Kabupaten Tanggamus.
            </p>

        </div>

        <!-- CARD -->

        <div class="dashboard-cards">

            <div class="dashboard-card">

                <div class="card-icon blue">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div class="card-info">
                    <h3>120</h3>
                    <span>Total Pemohon</span>
                </div>

            </div>

            <div class="dashboard-card">

                <div class="card-icon green">
                    <i class="fa-solid fa-file-circle-check"></i>
                </div>

                <div class="card-info">
                    <h3>25</h3>
                    <span>Verifikasi</span>
                </div>

            </div>

            <div class="dashboard-card">

                <div class="card-icon orange">
                    <i class="fa-solid fa-briefcase"></i>
                </div>

                <div class="card-info">
                    <h3>15</h3>
                    <span>Lowongan</span>
                </div>

            </div>

            <div class="dashboard-card">

                <div class="card-icon red">
                    <i class="fa-solid fa-id-card"></i>
                </div>

                <div class="card-info">
                    <h3>98</h3>
                    <span>AK-1 Terbit</span>
                </div>

            </div>

        </div>

        <!-- GRID -->

        <div class="dashboard-grid">

            <!-- GRAFIK -->

            <div class="chart-card">

                <div class="card-header">

                    <h4>Grafik Pengajuan AK-1</h4>

                </div>

                <canvas id="pengajuanChart"></canvas>

            </div>

            <!-- AKTIVITAS -->

            <div class="activity-card">

                <div class="card-header">

                    <h4>Aktivitas Terbaru</h4>

                </div>

                <ul class="activity-list">

                    <li>

                        <i class="fa-solid fa-user-plus"></i>

                        Pemohon baru mendaftar

                        <span>5 menit lalu</span>

                    </li>

                    <li>

                        <i class="fa-solid fa-file-circle-check"></i>

                        Verifikasi berhasil

                        <span>20 menit lalu</span>

                    </li>

                    <li>

                        <i class="fa-solid fa-briefcase"></i>

                        Lowongan ditambahkan

                        <span>1 jam lalu</span>

                    </li>

                    <li>

                        <i class="fa-solid fa-id-card"></i>

                        AK-1 berhasil diterbitkan

                        <span>2 jam lalu</span>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>

<?php require_once "../layout/footer.php"; 
?>