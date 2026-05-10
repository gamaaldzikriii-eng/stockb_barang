<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Laporan Stok Barang</h3>

<table class="table table-bordered table-striped mt-3">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>kategori</th>
            <th>stok</th>
            <th>minimal</th>
        </tr>
    </thead>
    <tbody>

    <?php
    $no = 1;
    $data = mysqli_query($conn, "SELECT * FROM barang");
    while($d = mysqli_fetch_array($data)){
    ?>

        <tr>
    <td><?= $no++; ?></td>
    <td><?= $d['kodebarang']; ?></td>
    <td><?= $d['kategori']; ?></td>
    <td><?= $d['stok']; ?></td>
    <td><?= $d['minimal_stok']; ?></td>
</tr>

    <?php } ?>

    </tbody>
</table>

</body>
</html>