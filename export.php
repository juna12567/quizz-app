<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Baca data dari CSV
if(!file_exists("data.csv")){
    die("Tidak ada data untuk diexport.");
}

$data = array_map('str_getcsv', file('data.csv'));

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header Excel
$sheet->setCellValue('A1', 'Nama');
$sheet->setCellValue('B1', 'NIP');
$sheet->setCellValue('C1', 'Departemen');
$sheet->setCellValue('D1', 'Unit');
$sheet->setCellValue('E1', 'Skor');

// Isi data
$row = 2;
foreach($data as $d){
    $sheet->setCellValue("A$row", $d[0]);
    $sheet->setCellValue("B$row", $d[1]);
    $sheet->setCellValue("C$row", $d[2]);
    $sheet->setCellValue("D$row", $d[3]);
    $sheet->setCellValue("E$row", $d[4]);
    $row++;
}

$writer = new Xlsx($spreadsheet);
$filename = "hasil-kuis.xlsx";

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="'.$filename.'"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit();
?>
