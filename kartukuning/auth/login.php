<?php
require_once "../config/config.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | <?= APP_NAME ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<!--
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
-->

<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/auth.css">
</head>

<body>

<section class="login-page">
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">

            <div class="col-xl-5 col-lg-6 col-md-8">

                <div class="login-card">

                    <div class="login-header">
                        <h2>Sistem Informasi AK-1</h2>
                        <p>
                            Silakan masuk menggunakan akun yang telah terdaftar
                            untuk mengakses layanan Kartu Pencari Kerja (AK-1).
                        </p>
                    </div>

                    <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        Email atau Password salah.
                    </div>
                    <?php endif; ?>

                    <form action="cek_login.php" method="POST" id="loginForm">

                        <div class="mb-3">
                            <label class="form-label">Email</label>

                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>

                                <input
                                    type="email"
                                    class="form-control"
                                    name="email"
                                    placeholder="Masukkan email"
                                    required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>

                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa-solid fa-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    id="password"
                                    class="form-control"
                                    name="password"
                                    placeholder="Masukkan password"
                                    required>

                                <button
                                    type="button"
                                    class="btn btn-light border"
                                    id="togglePassword">

                                    <i class="fa-solid fa-eye"></i>

                                </button>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="btn-login"
                            id="btnLogin">

                            <i class="fa-solid fa-right-to-bracket"></i>
                            MASUK

                        </button>

                    </form>

                    <div class="login-footer">
                        <p>
                            Belum memiliki akun?
                            <a href="registrasi.php">Daftar Sekarang</a>
                        </p>

                        <a href="<?= BASE_URL ?>">
                            ← Kembali ke Landing Page
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?= BASE_URL ?>assets/js/login.js"></script>


</body>
</html>
