<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
include 'koneksi.php';

$totalBarang = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM barang"));
$totalMasuk = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM barangmasuk"));
$totalKeluar = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM barang_keluar"));
$stokMenipis = mysqli_query($conn,"
    SELECT * FROM barang
    WHERE stok <= minimal_stok
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Gudang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
          body{
            background;#f4f6f9;
        }
        .sidebar{
            width:240px;
            height:100vh;
            position:fixed;
            background:#111827;
            color:white;
            padding-top:20px;
        }

        .logo{
            text-align:center;
            font-size:25px;
            font-weight:bold;
            margin-bottom:30px;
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
        }

        .topbar{
            background:white;
            padding:15px 30px;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
        }

        .content{
            padding:30px;
        }

        .card-box{
            border:none;
            border-radius:10px;
            color:white;
        }

        .chart-box{
            background:white;
            padding:20px;
            border-radius:10px;
            margin-top:30px;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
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
    <a href="laporan.php">laporan</a>
    <a href="logout.php" style="background;#dc3545;">logout</a>
</div>

<div class="main">

    <div class="topbar d-flex justify-content-between">
        <h4>Dashboard</h4>
        <input type="text" class="form-control w-25" placeholder="Cari...">
    </div>

    <div class="content">
        <?php if(mysqli_num_rows($stokMenipis) > 0){ ?>
<div class="alert alert-danger mt-4">
    <h5>⚠ Stok Menipis</h5>
    <hr>

    <?php
    while($s=mysqli_fetch_array($stokMenipis)){
        echo "
            <p>
                <b>$s[namabarang]</b>
                - stok $s[stok]
                (minimal $s[minimal_stok])
            </p>
        ";
    }
    ?>
</div>
<?php } ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card bg-primary card-box p-4">
                    <h5>Total Barang</h5>
                    <h1><?= $totalBarang ?></h1>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-success card-box p-4">
                    <h5>Barang Masuk</h5>
                    <h1><?= $totalMasuk ?></h1>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-danger card-box p-4">
                    <h5>Barang Keluar</h5>
                    <h1><?= $totalKeluar ?></h1>
                </div>
            </div>
        </div>

        <div class="chart-box">
            <h5>Grafik Gudang</h5>
            <canvas id="myChart"></canvas>
        </div>

    </div>

</div>

<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Barang', 'Masuk', 'Keluar'],
        datasets: [{
            label: 'Data Gudang',
            data: [<?= $totalBarang ?>, <?= $totalMasuk ?>, <?= $totalKeluar ?>],
            borderWidth: 1
        }]
    }
});
</script>

</body>
</html>