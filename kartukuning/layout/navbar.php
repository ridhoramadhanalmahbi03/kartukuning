<nav class="top-navbar">

    <div class="navbar-left">

        <button class="menu-toggle">

            <i class="fa-solid fa-bars"></i>

        </button>

        <div>

            <h4><?= $title ?? "Dashboard"; ?></h4>

            <small>Selamat datang kembali 👋</small>

        </div>

    </div>

    <div class="navbar-right">

        <div class="navbar-date">

            <i class="fa-regular fa-calendar"></i>

            <?= date("d F Y"); ?>

        </div>

        <div class="navbar-user">

            <div class="user-avatar">

                <i class="fa-solid fa-user"></i>

            </div>

            <div>

                <h6><?= $_SESSION['nama']; ?></h6>

                <span><?= ucfirst($_SESSION['role']); ?></span>

            </div>

        </div>

    </div>

</nav>