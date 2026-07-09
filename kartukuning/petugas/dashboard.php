<?php

require_once "../config/session.php";
require_once "../config/function.php";

cekRole("petugas");

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Dashboard Petugas</title>

</head>

<body>

<h1>Dashboard Petugas</h1>

<hr>

<p>

Selamat datang,

<b><?= $_SESSION['nama']; ?></b>

</p>

<p>

Role :

<b><?= $_SESSION['role']; ?></b>

</p>

<a href="../auth/logout.php">

Logout

</a>

</body>

</html>