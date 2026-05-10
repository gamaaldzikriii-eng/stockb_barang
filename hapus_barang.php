<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM barang WHERE idbarang='$id'");

header("Location: barang.php");
exit;
?>