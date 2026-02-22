<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_masjid"
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
