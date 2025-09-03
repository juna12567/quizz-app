<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$file = 'data.xlsx';

if (!file_exists($file)) {
    die("<h3 style='color:red;text-align:center;margin-top:50px;'>File data.xlsx belum ada!</h3>");
}

$spreadsheet = IOFactory::load($file);
$sheet = $spreadsheet->getActiveSheet();
$data = $sheet->toArray(null, true, true, true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .container-box {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        table th {
            background: #0d6efd;
            color: white;
            text-align: center;
        }
        table td {
            text-align: center;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
<div class="container-box">
    <h2>Hasil Quiz Peserta</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
            <?php
            // Ambil header (baris pertama)
            if (!empty($data)) {
                echo "<tr>";
                foreach ($data[1] as $header) {
                    echo "<th>" . htmlspecialchars($header) . "</th>";
                }
                echo "</tr>";
            }
            ?>
            </thead>
            <tbody>
            <?php
            // Tampilkan baris data selanjutnya
            $numRows = count($data);
            for ($row = 2; $row <= $numRows; $row++) {
                echo "<tr>";
                foreach ($data[$row] as $cell) {
                    echo "<td>" . htmlspecialchars($cell) . "</td>";
                }
                echo "</tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
