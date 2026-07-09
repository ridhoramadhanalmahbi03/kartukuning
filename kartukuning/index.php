<?php include 'template/header.php'; ?>
<?php include 'template/navbar.php'; ?>

<!-- HERO -->

<section class="hero" id="beranda">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<span class="hero-badge">

<i class="fa-solid fa-circle-check"></i>

Pelayanan Resmi Dinas Tenaga Kerja

</span>

<h1 class="hero-title mt-4">

Sistem Informasi

<span>

Pembuatan Kartu

Pencari Kerja (AK-1)

</span>

</h1>

<p class="hero-description">

Layanan pembuatan AK-1 secara online yang
memudahkan masyarakat Kabupaten Tanggamus
melakukan pendaftaran kapan saja dan di mana saja
dengan proses yang cepat, mudah, aman, dan transparan.

</p>

<div class="hero-check mt-4">

<div>

<i class="fa-solid fa-check-circle"></i>

Gratis

</div>

<div>

<i class="fa-solid fa-check-circle"></i>

100% Online

</div>

<div>

<i class="fa-solid fa-check-circle"></i>

Cepat

</div>

<div>

<i class="fa-solid fa-check-circle"></i>

Aman

</div>

</div>

<div class="hero-button mt-5">

<a href="<?= BASE_URL ?>auth/register.php"
class="btn btn-main">

Daftar Sekarang

</a>

<a href="<?= BASE_URL ?>auth/login.php"
class="btn btn-outline-primary ms-3">

Login

</a>

</div>

</div>

<div class="col-lg-6 text-center">

<img
src="<?= BASE_URL ?>assets/img/hero.png"
class="img-fluid hero-image"
alt="Hero">

</div>

</div>

</div>

</section>

<!-- =======================================
     KEUNGGULAN SISTEM
======================================== -->

<section class="features py-5">

<div class="container">

<div class="text-center mb-5">

<span class="hero-badge">

Mengapa Memilih SI AK-1

</span>

<h2 class="section-title mt-3">

Pelayanan Digital yang Lebih Mudah

</h2>

<p class="section-subtitle">

Nikmati layanan pembuatan Kartu AK-1 secara online
yang cepat, aman, dan transparan.

</p>

</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="feature-card">

<i class="fa-solid fa-bolt"></i>

<h4>Cepat</h4>

<p>

Proses pendaftaran menjadi lebih cepat
tanpa antre panjang.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="feature-card">

<i class="fa-solid fa-shield-halved"></i>

<h4>Aman</h4>

<p>

Data pemohon tersimpan dengan aman
dan terlindungi.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="feature-card">

<i class="fa-solid fa-laptop"></i>

<h4>100% Online</h4>

<p>

Pengajuan dapat dilakukan kapan saja
melalui website.

</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="feature-card">

<i class="fa-solid fa-file-lines"></i>

<h4>Paperless</h4>

<p>

Mengurangi penggunaan dokumen fisik
dengan sistem digital.

</p>

</div>

</div>

</div>

</div>

</section>

<!-- ==========================================
     QUICK ACCESS
========================================== -->

<section class="quick-access" id="layanan">

    <div class="container">

        <div class="text-center mb-5">

            <span class="hero-badge">

                Akses Cepat

            </span>

            <h2 class="section-title mt-3">

                Pilih Layanan

            </h2>

            <p class="section-subtitle">

                Gunakan menu berikut untuk mengakses layanan utama
                Sistem Informasi AK-1.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <a href="<?= BASE_URL ?>auth/register.php" class="quick-card">

                    <i class="fa-solid fa-user-plus"></i>

                    <h4>Daftar AK-1</h4>

                    <p>

                        Melakukan pendaftaran
                        sebagai pencari kerja.

                    </p>

                </a>

            </div>

            <div class="col-lg-3 col-md-6">

                <a href="#persyaratan" class="quick-card">

                    <i class="fa-solid fa-file-lines"></i>

                    <h4>Persyaratan</h4>

                    <p>

                        Lihat dokumen yang
                        harus disiapkan.

                    </p>

                </a>

            </div>

            <div class="col-lg-3 col-md-6">

                <a href="<?= BASE_URL ?>auth/login.php" class="quick-card">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <h4>Cek Status</h4>

                    <p>

                        Melihat status
                        pengajuan AK-1.

                    </p>

                </a>

            </div>

            <div class="col-lg-3 col-md-6">

                <a href="#" class="quick-card">

                    <i class="fa-solid fa-briefcase"></i>

                    <h4>Lowongan</h4>

                    <p>

                        Informasi lowongan
                        pekerjaan terbaru.

                    </p>

                </a>

            </div>

        </div>

    </div>

</section>

<!-- =====================================
     PERSYARATAN
===================================== -->

<!-- =====================================
     PERSYARATAN
===================================== -->

<section class="requirements" id="persyaratan">

    <div class="container">

        <div class="text-center mb-5">

            <span class="hero-badge">
                Persyaratan
            </span>

            <h2 class="section-title mt-3">
                Dokumen yang Harus Disiapkan
            </h2>

            <p class="section-subtitle">
                Pastikan seluruh dokumen telah disiapkan sebelum melakukan
                pendaftaran Kartu AK-1.
            </p>

        </div>

        <div class="requirements-grid">

            <!-- CARD 1 -->
            <div class="requirement-card">

                <span class="requirement-badge wajib">Wajib</span>

                <div class="requirement-icon">
                    <i class="fa-solid fa-id-card"></i>
                </div>

                <h4>KTP / KK</h4>

                <div class="requirement-list">

                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Fotokopi KTP / KK
                    </div>

                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Format JPG / PDF
                    </div>

                </div>

            </div>

            <!-- CARD 2 -->
            <div class="requirement-card">

                <span class="requirement-badge opsional">Opsional</span>

                <div class="requirement-icon">
                    <i class="fa-solid fa-certificate"></i>
                </div>

                <h4>Sertifikat Keterampilan</h4>

                <div class="requirement-list">

                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Bagi yang memiliki
                    </div>

                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Format JPG / PDF
                    </div>

                </div>

            </div>

            <!-- CARD 3 -->
            <div class="requirement-card">

                <span class="requirement-badge wajib">Wajib</span>

                <div class="requirement-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <h4>Ijazah</h4>

                <div class="requirement-list">

                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Fotokopi Ijazah
                    </div>

                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Format JPG / PDF
                    </div>

                </div>

            </div>

            <!-- CARD 4 -->
            <div class="requirement-card">

                <span class="requirement-badge wajib">Wajib</span>

                <div class="requirement-icon">
                    <i class="fa-solid fa-image"></i>
                </div>

                <h4>Pas Foto</h4>

                <div class="requirement-list">

                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Ukuran 3x4
                    </div>

                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Format JPG
                    </div>

                </div>

            </div>

            <!-- CARD 5 -->
            <div class="requirement-card">

                <span class="requirement-badge opsional">Opsional</span>

                <div class="requirement-icon">
                    <i class="fa-solid fa-briefcase"></i>
                </div>

                <h4>Surat Pengalaman Kerja</h4>

                <div class="requirement-list">

                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Jika sudah bekerja
                    </div>

                    <div>
                        <i class="fa-solid fa-circle-check"></i>
                        Format JPG / PDF
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =====================================
     ALUR PEMBUATAN
===================================== -->

<section class="timeline-section" id="alur">

    <div class="container">

        <div class="text-center mb-5">

            <span class="hero-badge">
                Alur Pembuatan
            </span>

            <h2 class="section-title mt-3">
                Proses Pembuatan AK-1
            </h2>

            <p class="section-subtitle">
                Ikuti langkah-langkah berikut untuk melakukan pendaftaran
                Kartu Pencari Kerja (AK-1).
            </p>

        </div>

        <div class="timeline-wrapper">

            <div class="timeline-line"></div>

            <!-- STEP 1 -->
            <div class="timeline-card">

                <div class="timeline-number">1</div>

                <div class="timeline-icon">
                    <i class="fa-solid fa-user-plus"></i>
                </div>

                <h4>Daftar Akun</h4>

                <p>
                    Membuat akun menggunakan email
                    dan NIK.
                </p>

            </div>

            <!-- STEP 2 -->
            <div class="timeline-card">

                <div class="timeline-number">2</div>

                <div class="timeline-icon">
                    <i class="fa-solid fa-address-card"></i>
                </div>

                <h4>Lengkapi Biodata</h4>

                <p>
                    Lengkapi seluruh data diri
                    sesuai identitas.
                </p>

            </div>

            <!-- STEP 3 -->
            <div class="timeline-card">

                <div class="timeline-number">3</div>

                <div class="timeline-icon">
                    <i class="fa-solid fa-file-arrow-up"></i>
                </div>

                <h4>Upload Dokumen</h4>

                <p>
                    Upload seluruh persyaratan
                    yang dibutuhkan.
                </p>

            </div>

            <!-- STEP 4 -->
            <div class="timeline-card">

                <div class="timeline-number">4</div>

                <div class="timeline-icon">
                    <i class="fa-solid fa-user-check"></i>
                </div>

                <h4>Verifikasi</h4>

                <p>
                    Petugas melakukan
                    pemeriksaan data.
                </p>

            </div>

            <!-- STEP 5 -->
            <div class="timeline-card">

                <div class="timeline-number">5</div>

                <div class="timeline-icon">
                    <i class="fa-solid fa-print"></i>
                </div>

                <h4>Cetak AK-1</h4>

                <p>
                    AK-1 siap diunduh
                    dan dicetak.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- =====================================
     FAQ
===================================== -->

<section class="faq-section" id="faq">

    <div class="container">

        <div class="text-center mb-5">

            <span class="hero-badge">
                FAQ
            </span>

            <h2 class="section-title mt-3">
                Pertanyaan yang Sering Diajukan
            </h2>

            <p class="section-subtitle">
                Temukan jawaban dari pertanyaan yang paling sering diajukan
                mengenai layanan pembuatan Kartu AK-1.
            </p>

        </div>

        <div class="accordion shadow-sm" id="faqAccordion">

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq1">

                        Apa itu Kartu AK-1?

                    </button>

                </h2>

                <div id="faq1"
                    class="accordion-collapse collapse show"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        AK-1 (Kartu Kuning) merupakan kartu tanda pencari kerja
                        yang diterbitkan oleh Dinas Tenaga Kerja sebagai bukti
                        bahwa seseorang telah terdaftar sebagai pencari kerja.

                    </div>

                </div>

            </div>

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq2">

                        Apakah layanan ini dipungut biaya?

                    </button>

                </h2>

                <div id="faq2"
                    class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Tidak. Seluruh layanan pembuatan AK-1 tidak dipungut biaya.

                    </div>

                </div>

            </div>

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq3">

                        Berapa lama proses verifikasi?

                    </button>

                </h2>

                <div id="faq3"
                    class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Verifikasi dilakukan oleh petugas sesuai antrean
                        pengajuan dan umumnya selesai dalam hari kerja.

                    </div>

                </div>

            </div>

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq4">

                        Bagaimana jika dokumen ditolak?

                    </button>

                </h2>

                <div id="faq4"
                    class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Pemohon dapat memperbaiki data atau mengunggah kembali
                        dokumen sesuai catatan dari petugas.

                    </div>

                </div>

            </div>

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq5">

                        Apakah AK-1 dapat dicetak kembali?

                    </button>

                </h2>

                <div id="faq5"
                    class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        Ya. AK-1 yang telah disetujui dapat diunduh dan dicetak kembali
                        melalui akun pemohon.

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =====================================
     CONTACT
===================================== -->

<section class="contact-section" id="kontak">

    <div class="container">

        <div class="text-center mb-5">

            <span class="hero-badge">
                Hubungi Kami
            </span>

            <h2 class="section-title mt-3">
                Dinas Tenaga Kerja Kabupaten Tanggamus
            </h2>

            <p class="section-subtitle">
                Jika mengalami kendala atau membutuhkan informasi mengenai layanan
                AK-1, silakan menghubungi kami melalui kontak berikut.
            </p>

        </div>

        <div class="row g-4">

            <!-- Informasi -->

            <div class="col-lg-5">

                <div class="contact-card">

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <div>
                            <h5>Alamat</h5>

                            <p>
                                Jl. Jend. Suprapto, Kp. Baru, Kec. Kota Agung Tim,
                                Kabupaten Tanggamus, Lampung 35384
                            </p>
                        </div>

                    </div>

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>

                        <div>

                            <h5>Telepon</h5>

                            <p>(0722) XXXXXXX</p>

                        </div>

                    </div>

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <div>

                            <h5>Email</h5>

                            <p>disnaker.kabtanggamus@gmail.com</p>

                        </div>

                    </div>

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>

                        <div>

                            <h5>Jam Pelayanan</h5>

                            <p>Senin - Jumat<br>08.00 - 16.00 WIB</p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Google Maps -->

            <div class="col-lg-7">

                <div class="map-card">

                    <iframe
                        src="https://www.google.com/maps?q=Dinas+Tenaga+Kerja+Kabupaten+Tanggamus&output=embed"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        loading="lazy">
                    </iframe>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =====================================
     FOOTER
===================================== -->

<footer class="footer">

    <div class="container">

        <div class="row gy-5">

            <!-- Logo -->
            <div class="col-lg-4">

                <div class="footer-brand">

                    <img src="<?= BASE_URL ?>assets/img/logo.png"
                        width="70"
                        class="mb-3">

                    <h4>Sistem Informasi AK-1</h4>

                    <p>

                        Sistem Informasi Pelayanan Pembuatan
                        Kartu Pencari Kerja (AK-1)
                        Dinas Tenaga Kerja Kabupaten Tanggamus.

                    </p>

                </div>

            </div>

            <!-- Menu -->

            <div class="col-lg-2">

                <h5>Menu</h5>

                <ul class="footer-link">

                    <li><a href="#home">Beranda</a></li>

                    <li><a href="#persyaratan">Persyaratan</a></li>

                    <li><a href="#alur">Alur</a></li>

                    <li><a href="#faq">FAQ</a></li>

                    <li><a href="#kontak">Kontak</a></li>

                </ul>

            </div>

            <!-- Layanan -->

            <div class="col-lg-3">

                <h5>Layanan</h5>

                <ul class="footer-link">

                    <li><a href="#">Daftar AK-1</a></li>

                    <li><a href="#">Login</a></li>

                    <li><a href="#">Lowongan Kerja</a></li>

                </ul>

            </div>

            <!-- Kontak -->

            <div class="col-lg-3">

                <h5>Kontak</h5>

                <ul class="footer-contact">

                    <li>

                        <i class="fa-solid fa-location-dot"></i>

                        Kota Agung, Tanggamus

                    </li>

                    <li>

                        <i class="fa-solid fa-phone"></i>

                        (0722) XXXXXXX

                    </li>

                    <li>

                        <i class="fa-solid fa-envelope"></i>

                        disnaker@tanggamuskab.go.id

                    </li>

                </ul>

            </div>

        </div>

        <hr>

        <div class="footer-bottom">

            © 2026 Sistem Informasi AK-1 |
            Dinas Tenaga Kerja Kabupaten Tanggamus

        </div>

    </div>

</footer>

<!-- ===========================
     TENTANG AK-1
=========================== -->

<section class="about py-5" id="tentang">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 text-center mb-4 mb-lg-0">

                <img src="<?= BASE_URL ?>assets/img/about.png"
                     class="img-fluid about-img"
                     alt="Tentang AK-1">

            </div>

            <div class="col-lg-6">

                <span class="badge bg-primary mb-3">
                    Tentang AK-1
                </span>

                <h2 class="fw-bold mb-4">
                    Apa itu Kartu Pencari Kerja (AK-1)?
                </h2>

                <p class="text-muted">

                    Kartu Pencari Kerja (AK-1), yang sering dikenal
                    sebagai Kartu Kuning, merupakan dokumen resmi
                    yang diterbitkan oleh Dinas Tenaga Kerja sebagai
                    bukti bahwa seseorang telah terdaftar sebagai
                    pencari kerja.

                </p>

                <p class="text-muted">

                    Melalui sistem ini, masyarakat dapat melakukan
                    pendaftaran secara online, mengunggah dokumen,
                    memantau status pengajuan, hingga mencetak
                    kartu AK-1 dengan lebih mudah dan efisien.

                </p>

                <div class="row mt-4">

                    <div class="col-6">

                        <div class="about-box">

                            <i class="fa-solid fa-check"></i>

                            Mudah Digunakan

                        </div>

                    </div>

                    <div class="col-6">

                        <div class="about-box">

                            <i class="fa-solid fa-shield-halved"></i>

                            Aman & Terpercaya

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<?php include 'template/footer.php'; ?>