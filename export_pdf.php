<?php

require_once "vendor/fpdf.php";
require_once "config/database.php";

$database = new Database();
$conn = $database->connect();

$pdf = new FPDF("L", "mm", "A4");

$pdf->AddPage();

$pdf->SetTitle("Laporan Data Event");

$pdf->SetFont("Arial", "B", 16);

$pdf->Cell(0, 10, "LAPORAN DATA PENDAFTARAN EVENT", 0, 1, "C");

$pdf->Ln(5);

$pdf->SetFont("Arial", "B", 10);

$pdf->Cell(10, 10, "No", 1, 0, "C");
$pdf->Cell(35, 10, "ID", 1, 0, "C");
$pdf->Cell(45, 10, "Nama Peserta", 1, 0, "C");
$pdf->Cell(60, 10, "Email", 1, 0, "C");
$pdf->Cell(35, 10, "No HP", 1, 0, "C");
$pdf->Cell(50, 10, "Nama Event", 1, 0, "C");
$pdf->Cell(30, 10, "Kategori", 1, 0, "C");
$pdf->Cell(30, 10, "Status", 1, 1, "C");

$pdf->SetFont("Arial", "", 10);

$query = mysqli_query(
    $conn,
    "SELECT * FROM event_registration ORDER BY id_pendaftaran DESC"
);

$no = 1;

while ($row = mysqli_fetch_assoc($query)) {

    $pdf->Cell(10, 10, $no++, 1, 0, "C");
    $pdf->Cell(35, 10, $row['id_pendaftaran'], 1, 0);
    $pdf->Cell(45, 10, $row['nama_peserta'], 1, 0);
    $pdf->Cell(60, 10, $row['email'], 1, 0);
    $pdf->Cell(35, 10, $row['no_hp'], 1, 0);
    $pdf->Cell(50, 10, $row['nama_event'], 1, 0);
    $pdf->Cell(30, 10, $row['kategori'], 1, 0, "C");
    $pdf->Cell(30, 10, $row['status'], 1, 1, "C");

}

$pdf->Output(
    "I",
    "Laporan_Data_Event.pdf"
);

?>