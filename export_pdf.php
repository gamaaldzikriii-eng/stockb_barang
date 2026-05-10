<?php
include 'koneksi.php';
require('fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);

// Judul
$pdf->Cell(190,10,'Laporan Stok Barang',0,1,'C');
$pdf->Ln(5);

// Header tabel
$pdf->Cell(40,10,'Kode',1);
$pdf->Cell(80,10,'Nama Barang',1);
$pdf->Cell(30,10,'Stok',1);
$pdf->Ln();

$data = mysqli_query($conn, "SELECT * FROM barang");

while($row = mysqli_fetch_array($data)){
    $pdf->Cell(40,10,$row['kode'],1);
    $pdf->Cell(80,10,$row['nama'],1);
    $pdf->Cell(30,10,$row['stok'],1);
    $pdf->Ln();
}

$pdf->Output();
?>