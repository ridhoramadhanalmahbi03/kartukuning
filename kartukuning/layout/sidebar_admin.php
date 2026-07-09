<div class="sidebar">

    <!-- Logo -->

    <div class="logo">

        <div class="logo-icon">

            <i class="fa-solid fa-id-card"></i>

        </div>

        <div class="logo-text">

            <h4>AK-1</h4>

            <span>Dashboard Admin</span>

        </div>

    </div>

    <!-- User -->

    <div class="sidebar-user">

        <div class="avatar">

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

            <a href="dashboard.php" class="active">

                <i class="fa-solid fa-house"></i>

                Dashboard

            </a>

        </li>

        <li>

            <a href="pemohon.php">

                <i class="fa-solid fa-users"></i>

                Data Pemohon

            </a>

        </li>

        <li>

            <a href="verifikasi.php">

                <i class="fa-solid fa-file-circle-check"></i>

                Verifikasi

            </a>

        </li>

        <li>

            <a href="lowongan.php">

                <i class="fa-solid fa-briefcase"></i>

                Lowongan

            </a>

        </li>

        <li>

            <a href="ak1.php">

                <i class="fa-solid fa-address-card"></i>

                Data AK-1

            </a>

        </li>

        <li>

            <a href="laporan.php">

                <i class="fa-solid fa-chart-column"></i>

                Laporan

            </a>

        </li>

    </ul>

    <!-- Logout -->

    <div class="sidebar-footer">

        <a href="../auth/logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </div>

</div>