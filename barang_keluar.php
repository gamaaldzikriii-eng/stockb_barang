<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
include 'koneksi.php';
if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"
        DELETE FROM barang_keluar
        WHERE id='$id'
    ");

    echo "<script>
        alert('Data berhasil dihapus');
        window.location='barang_keluar.php';
    </script>";
}

if(isset($_POST['simpan'])){
    $kode = $_POST['kodebarang'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    $ambil = mysqli_query($conn,"SELECT * FROM barang WHERE kodebarang='$kode'");
    $data = mysqli_fetch_array($ambil);

    $nama = $data['namabarang'];
    $stokLama = $data['stok'];

    if($jumlah > $stokLama){
        echo "<script>alert('Stok tidak cukup');</script>";
    }else{
        $stokBaru = $stokLama - $jumlah;

        mysqli_query($conn,"
            INSERT INTO barangkeluar(kodebarang,namabarang,jumlah,tanggal)
            VALUES('$kode','$nama','$jumlah','$tanggal')
        ");

        mysqli_query($conn,"
            UPDATE barang SET stok='$stokBaru'
            WHERE kodebarang='$kode'
        ");

        echo "<script>alert('Barang_keluar berhasil');</script>";
    }
}

$riwayat = mysqli_query($conn,"
    SELECT * FROM barangkeluar
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Barang Keluar</title>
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

        .logo{
            color:white;
            text-align:center;
            font-size:24px;
            font-weight:bold;
            margin-bottom:25px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 25px;
        }

        .sidebar a:hover{
            background:#2563eb;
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
    <a href="logout.php" style="background;#dc3545;">logout</a>
</div>

<div class="main">

    <div class="box">
        <h3>Barang_Keluar</h3>

        <form method="POST" class="row g-3 mt-2">

            <div class="col-md-4">
                <select name="kodebarang" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>

                    <?php
                    $barang = mysqli_query($conn,"SELECT * FROM barang");
                    while($b=mysqli_fetch_array($barang)){
                        echo "<option value='$b[kodebarang]'>
                                $b[kodebarang] - $b[namabarang]
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-3">
                <input type="number" name="jumlah"
                       class="form-control"
                       placeholder="Jumlah Keluar" required>
            </div>

            <div class="col-md-3">
                <input type="date" name="tanggal"
                       class="form-control" required>
            </div>

            <div class="col-md-2">
                <button class="btn btn-danger w-100"
                        name="simpan">Simpan</button>
            </div>

        </form>
    </div>

    <div class="box">
        <h3>Riwayat Barang Keluar</h3>

        <table class="table table-bordered table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
</td>
     </tr>
            </thead>
            <tbody>

            <?php
            $no=1;
            while($r=mysqli_fetch_array($riwayat)){
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $r['kodebarang'] ?></td>
                    <td><?= $r['namabarang'] ?></td>
                    <td><?= $r['jumlah'] ?></td>
                    <td><?= $r['tanggal'] ?></td>
                </tr>
            <?php } ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>