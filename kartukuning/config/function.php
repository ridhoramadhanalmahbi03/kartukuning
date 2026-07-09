<?php

// =====================================
// CEK ROLE
// =====================================

function cekRole($role)
{

    if ($_SESSION['role'] != $role) {

        header("Location: ../auth/login.php");

        exit;

    }

}