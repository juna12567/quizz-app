<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz 20 Soal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .quiz-container {
            max-width: 900px;
            margin: 30px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .quiz-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .question {
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            background: #fafafa;
        }
        .btn-submit {
            display: block;
            width: 100%;
            padding: 12px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="quiz-container">
    <div class="quiz-header">
        <h2>Quiz Penilaian 20 Soal</h2>
        <p>Isi data diri dan jawab semua soal berikut</p>
    </div>

    <form method="post" action="save.php">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">NIP</label>
                <input type="text" class="form-control" name="nip" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Departemen</label>
                <input type="text" class="form-control" name="departemen" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Unit</label>
                <input type="text" class="form-control" name="unit" required>
            </div>
        </div>

        <h4 class="mt-4 mb-3">Jawablah pertanyaan berikut:</h4>

        <?php
        $questions = [
            "Ibu kota Indonesia adalah?" => ["Jakarta", "Bandung", "Surabaya", "Medan", 0],
            "Hasil dari 5+7 adalah?" => ["10", "11", "12", "13", 2],
            "Planet terbesar di tata surya?" => ["Bumi", "Mars", "Saturnus", "Jupiter", 3],
            "Proklamasi kemerdekaan Indonesia tahun?" => ["1940", "1942", "1945", "1950", 2],
            "Gunung tertinggi di Indonesia?" => ["Semeru", "Rinjani", "Cartenz", "Kerinci", 2],
            "Presiden pertama Indonesia?" => ["Soekarno", "Soeharto", "Habibie", "Jokowi", 0],
            "Lambang negara Indonesia?" => ["Merpati", "Garuda", "Elang", "Rajawali", 1],
            "Benua terbesar di dunia?" => ["Asia", "Afrika", "Eropa", "Australia", 0],
            "Laut terluas di dunia?" => ["Atlantik", "Pasifik", "Hindia", "Arktik", 1],
            "Gunung tertinggi di dunia?" => ["Everest", "Kilimanjaro", "Elbrus", "Denali", 0],
            "Mata uang Jepang?" => ["Won", "Yen", "Yuan", "Ringgit", 1],
            "Ibukota Inggris?" => ["Paris", "Berlin", "London", "Madrid", 2],
            "Simbol kimia air?" => ["O2", "H2", "H2O", "HO", 2],
            "Benua terkecil di dunia?" => ["Australia", "Afrika", "Antartika", "Eropa", 0],
            "Jumlah provinsi di Indonesia (2023)?" => ["34", "37", "38", "40", 2],
            "Bahasa resmi PBB?" => ["Arab, China, Inggris, Prancis, Rusia, Spanyol", "Hanya Inggris", "Semua bahasa", "Indonesia", 0],
            "Presiden AS pertama?" => ["Abraham Lincoln", "George Washington", "John Adams", "Thomas Jefferson", 1],
            "Penemu lampu pijar?" => ["Tesla", "Einstein", "Edison", "Newton", 2],
            "Perusahaan pembuat Windows?" => ["Apple", "Microsoft", "Google", "Linux", 1],
            "Ibukota Korea Selatan?" => ["Busan", "Seoul", "Tokyo", "Pyongyang", 1]
        ];

        $no = 1;
        foreach ($questions as $q => $opts) {
            echo "<div class='question'>";
            echo "<p><strong>$no. $q</strong></p>";
            for ($i = 0; $i < 4; $i++) {
                echo "<div class='form-check'>
                        <input class='form-check-input' type='radio' name='q$no' value='$i' required>
                        <label class='form-check-label'>{$opts[$i]}</label>
                      </div>";
            }
            echo "</div>";
            $no++;
        }
        ?>

        <button type="submit" class="btn btn-primary btn-submit mt-3">Kirim Jawaban</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
