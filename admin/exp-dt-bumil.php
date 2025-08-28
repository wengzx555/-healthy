<?php
// Memanggil library FPDF
require('library/fpdf.php');
include 'koneksi.php';

// Instance object dan pengaturan halaman PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// Header
$pdf->SetFont('Times', 'B', 13);
$pdf->Cell(200, 10, 'DATA IBU HAMIL POSYANDU', 0, 1, 'L');
$pdf->Cell(10, 10, '', 0, 1); // Spacer

// Header tabel
$pdf->SetFont('Helvetica', 'B', 8);
$pdf->Cell(10, 7, 'NO', 1, 0, 'C');
$pdf->Cell(30, 7, 'NAMA LENGKAP', 1, 0, 'L');
$pdf->Cell(32, 7, 'ALAMAT', 1, 0, 'L');
$pdf->Cell(15, 7, 'UMUR', 1, 0, 'L');
$pdf->Cell(33, 7, 'GOLONGAN DARAH', 1, 0, 'L');
$pdf->Cell(30, 7, 'USIA KEHAMILAN', 1, 0, 'L');
$pdf->Cell(40, 7, 'TANGGAL KUNJUNGAN', 1, 1, 'L');

// Data dari database
$pdf->SetFont('Times', '', 10);
$no = 1;
$data = mysqli_query($db, "SELECT * FROM tb_bumil");
while ($d = mysqli_fetch_array($data)) {
    $pdf->Cell(10, 6, $no++, 1, 0, 'C');
    $pdf->Cell(30, 6, $d['nama_lengkap'], 1, 0);
    $pdf->Cell(32, 6, $d['alamat'], 1, 0);
    $pdf->Cell(15, 6, $d['umur'], 1, 0, 'L');
    $pdf->Cell(33, 6, $d['golongan_darah'], 1, 0, 'C');
    $pdf->Cell(30, 6, $d['usia_kehamilan'], 1, 0, 'L');
    $pdf->Cell(40, 6, $d['tanggal_kunjungan'], 1, 1);
}

// Output file PDF
$pdf->Output();
?>
