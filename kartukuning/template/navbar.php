<nav class="navbar navbar-expand-lg custom-navbar fixed-top">

    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>">

            <img src="<?= BASE_URL ?>assets/img/logo-kabupaten.png"
                 alt="Logo Kabupaten"
                 width="50"
                 class="me-3">

            <div>

                <h5 class="mb-0 fw-bold">SI AK-1</h5>

                <small>Dinas Tenaga Kerja Kabupaten Tanggamus</small>

            </div>

        </a>

        <!-- Button Mobile -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse"
             id="navbarMenu">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="#beranda">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#persyaratan">Persyaratan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#alur">Alur</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#faq">FAQ</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>

            </ul>

            <a href="<?= BASE_URL ?>auth/login.php"
               class="btn btn-main">

                <i class="fa-solid fa-right-to-bracket"></i>
                Login

            </a>

        </div>

    </div>

</nav>