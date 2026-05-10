<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "gudang"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi berhasil";

?>