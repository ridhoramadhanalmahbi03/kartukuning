<?php

require_once "config.php";

$conn = mysqli_connect(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME
);

if (!$conn) {
    die("Koneksi Database Gagal : " . mysqli_connect_error());
}

// Mengatur charset database
mysqli_set_charset($conn, "utf8mb4");