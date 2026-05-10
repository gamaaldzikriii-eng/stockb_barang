<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM barang WHERE idbarang='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $kode = $_POST['kodebarang'];
    $nama = $_POST['namabarang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $minimal = $_POST['minimal'];

    mysqli_query($conn,"
        UPDATE barang SET
        kodebarang='$kode',
        namabarang='$nama',
        kategori='$kategori',
        stok='$stok',
        minimal_stok='$minimal'
        WHERE idbarang='$id'
    ");

    header("Location: barang.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9;">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3>Edit Barang</h3>

        <form method="POST">
            <input type="text" name="kodebarang" class="form-control mb-3"
                   value="<?= $d['kodebarang'] ?>">

            <input type="text" name="namabarang" class="form-control mb-3"
                   value="<?= $d['namabarang'] ?>">

            <input type="text" name="kategori" class="form-control mb-3"
                   value="<?= $d['kategori'] ?>">

            <input type="number" name="stok" class="form-control mb-3"
                   value="<?= $d['stok'] ?>">

            <input type="number" name="minimal" class="form-control mb-3"
                   value="<?= $d['minimal_stok'] ?>">

            <button name="update" class="btn btn-primary">Update</button>
            <a href="barang.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>