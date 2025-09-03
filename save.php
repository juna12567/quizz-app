<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

// Kunci jawaban
$answers = [0,2,3,2,2,0,1,0,1,0,1,2,2,0,2,0,1,2,1,1];

// Ambil data form
$nama = $_POST['nama'];
$nip = $_POST['nip'];
$departemen = $_POST['departemen'];
$unit = $_POST['unit'];

$score = 0;
for ($i = 1; $i <= 20; $i++) {
    if (isset($_POST["q$i"]) && $_POST["q$i"] == $answers[$i-1]) {
        $score += 5; // 20 soal x 5 poin = 100
    }
}

if ($score < 70) {
    echo "<script>alert('Nilai Anda $score, silakan ulangi soal.');window.location='index.php';</script>";
    exit;
}

// Simpan ke Excel
$file = 'data.xlsx';

if (file_exists($file)) {
    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $row = $sheet->getHighestRow() + 1;
} else {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1', 'Nama')
          ->setCellValue('B1', 'NIP')
          ->setCellValue('C1', 'Departemen')
          ->setCellValue('D1', 'Unit')
          ->setCellValue('E1', 'Nilai');
    $row = 2;
}

$sheet->setCellValue("A$row", $nama)
      ->setCellValue("B$row", $nip)
      ->setCellValue("C$row", $departemen)
      ->setCellValue("D$row", $unit)
      ->setCellValue("E$row", $score);

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save($file);

echo "<script>alert('Data berhasil disimpan. Nilai Anda: $score');window.location='index.php';</script>";
?>
