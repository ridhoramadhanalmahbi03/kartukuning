<?php

echo "<h3>Password Admin</h3>";
echo password_hash("admin123", PASSWORD_DEFAULT);

echo "<br><br>";

echo "<h3>Password Petugas</h3>";
echo password_hash("petugas123", PASSWORD_DEFAULT);

?>