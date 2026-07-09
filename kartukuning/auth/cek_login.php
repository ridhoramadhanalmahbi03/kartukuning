<?php

session_start();

require_once "../config/config.php";
require_once "../config/koneksi.php";

// ===============================
// Ambil Data Login
// ===============================

$email    = trim($_POST['email']);
$password = $_POST['password'];

// ===============================
// Validasi Input
// ===============================

if (empty($email) || empty($password)) {

    header("Location: login.php?error=kosong");
    exit;

}

// ===============================
// Cek Email
// ===============================

$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");

if (mysqli_num_rows($query) == 0) {

    header("Location: login.php?error=email");
    exit;

}

$user = mysqli_fetch_assoc($query);

// ===============================
// Cek Status
// ===============================

if ($user['status'] != 'aktif') {

    header("Location: login.php?error=status");
    exit;

}

// ===============================
// Verifikasi Password
// ===============================

if (!password_verify($password, $user['password'])) {

    header("Location: login.php?error=password");
    exit;

}

// ===============================
// Buat Session
// ===============================

$_SESSION['login'] = true;
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['nama'] = $user['nama_lengkap'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];

// ===============================
// Redirect Role
// ===============================

switch ($user['role']) {

    case 'admin':

        header("Location: ../admin/dashboard.php");
        break;

    case 'petugas':

        header("Location: ../petugas/dashboard.php");
        break;

    case 'pemohon':

        header("Location: ../pemohon/dashboard.php");
        break;

    default:

        session_destroy();

        header("Location: login.php");
        break;

}

exit;