<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $kode = $_POST['kodeBarang'];
    $nama = $_POST['namaBarang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $minimal = $_POST['minimalStok'];

    mysqli_query($conn,"
        INSERT INTO barang(kodebarang,namabarang,kategori,stok,minimal_stok)
        VALUES('$kode','$nama','$kategori','$stok','$minimal')
    ");
}

$data = mysqli_query($conn,"SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .sidebar{
            width:240px;
            height:100vh;
            position:fixed;
            background:#111827;
            padding-top:20px;
        }

        .sidebar a,.logo{
            color:white;
            display:block;
            text-decoration:none;
            padding:15px 25px;
        }

        .sidebar a:hover{
            background:#2563eb;
        }

        .logo{
            font-size:24px;
            font-weight:bold;
            text-align:center;
        }

        .main{
            margin-left:240px;
            padding:30px;
        }

        .box{
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 3px 10px rgba(0,0,0,.1);
            margin-bottom:30px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">GUDANG</div>
    <a href="index.php">Dashboard</a>
    <a href="barang.php">Data Barang</a>
    <a href="barang_masuk.php">Barang Masuk</a>
    <a href="barang_keluar.php">Barang Keluar</a>
    <a href="logout.php" style="background:#dc3545;">Logout</a>
</div>

<div class="main">

    <div class="box">
        <h3>Tambah Barang</h3>
        <form method="POST" class="row g-3 mt-2">
            <div class="col-md-2">
                <input type="text" name="kodeBarang" class="form-control" placeholder="Kode Barang" required>
            </div>

            <div class="col-md-3">
                <input type="text" name="namaBarang" class="form-control" placeholder="Nama Barang" required>
            </div>

            <div class="col-md-2">
                <input type="text" name="kategori" class="form-control" placeholder="Kategori" required>
            </div>

            <div class="col-md-2">
                <input type="number" name="stok" class="form-control" placeholder="Stok" required>
            </div>

            <div class="col-md-2">
                <input type="number" name="minimalStok" class="form-control" placeholder="Minimal Stok" required>
            </div>

            <div class="col-md-1">
                <button class="btn btn-primary w-100" name="simpan">Save</button>
            </div>
        </form>
    </div>

    <div class="box">
        <h3>Data Barang</h3>

        <table class="table table-bordered table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Minimal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $no=1;
            while($d=mysqli_fetch_array($data)){

                if($d['stok'] <= $d['minimal_stok']){
                    $status = "<span class='badge bg-danger'>Stok Menipis</span>";
                }else{
                    $status = "<span class='badge bg-success'>Aman</span>";
                }
            ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['kodebarang'] ?></td>
                    <td><?= $d['namabarang'] ?></td>
                    <td><?= $d['kategori'] ?></td>
                    <td><?= $d['stok'] ?></td>
                    <td><?= $d['minimal_stok'] ?></td>
                    <td><?= $status ?></td>
                    <td>
    <a href="edit_barang.php?id=<?= $d['idbarang'] ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="hapus_barang.php?id=<?= $d['idbarang'] ?>" class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin hapus?')">Hapus</a>
</td>
                </tr>

            <?php } ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>