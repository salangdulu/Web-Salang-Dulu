<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_aware");
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
}
if (!$koneksi) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>
