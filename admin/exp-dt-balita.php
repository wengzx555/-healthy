<?php
// Memanggil library FPDF
require('library/fpdf.php');
include 'koneksi.php';

// Instance object dan pengaturan halaman PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// Header
$pdf->SetFont('Times', 'B', 13);
$pdf->Cell(200, 10, 'DATA BALITA POSYANDU', 0, 1, 'L');
$pdf->Cell(10, 10, '', 0, 1); // Spacer

// Header tabel
$pdf->SetFont('Times', 'B', 9);
$pdf->Cell(10, 7, 'NO', 1, 0, 'C');
$pdf->Cell(38, 7, 'NAMA LENGKAP', 1, 0, 'L');
$pdf->Cell(35, 7, 'TTL', 1, 0, 'L');
$pdf->Cell(28, 7, 'JENIS KELAMIN', 1, 0, 'C');
$pdf->Cell(25, 7, 'BERAT BADAN', 1, 0, 'C');
$pdf->Cell(25, 7, 'TINGGI BADAN', 1, 0, 'C');
$pdf->Cell(32, 7, 'STATUS IMUNISASI', 1, 1, 'C');

// Data dari database
$pdf->SetFont('Times', '', 10);
$no = 1;
$data = mysqli_query($db, "SELECT * FROM tb_balita");
while ($d = mysqli_fetch_array($data)) {
    $pdf->Cell(10, 6, $no++, 1, 0, 'C');
    $pdf->Cell(38, 6, $d['nama_lengkap'], 1, 0);
    $pdf->Cell(35, 6, $d['temp_tanggal_lahir'], 1, 0);
    $pdf->Cell(28, 6, $d['jenis_kelamin'], 1, 0, 'L');
    $pdf->Cell(25, 6, $d['berat_badan'], 1, 0, 'L');
    $pdf->Cell(25, 6, $d['tinggi_badan'], 1, 0, 'L');
    $pdf->Cell(32, 6, $d['status_imunisasi'], 1, 1);
}

// Output file PDF
$pdf->Output();
?>
