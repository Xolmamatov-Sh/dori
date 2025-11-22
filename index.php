<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Dori topuvchi tizim</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #00aaff, #00d4ff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 500px;
        }
        h1 {
            color: #007bff;
        }
        input[type="text"] {
            width: 90%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }
        button {
            background: linear-gradient(to right, #007bff, #00c6ff);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            opacity: 0.9;
        }
        .results {
            margin-top: 20px;
        }
        .card {
            background: #fdfdfd;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin: 15px auto;
            width: 80%;
            text-align: center;
        }
        .card h3 {
            margin-bottom: 10px;
            color: #333;
        }
        .card p {
            margin: 5px 0;
            color: #444;
        }
        .card hr {
            border: none;
            border-top: 2px solid #eee;
            margin: 10px 0;
        }
        .not-found {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>💊 Dori topuvchi tizim</h1>

    <form method="GET">
        <input type="text" name="kasallik" placeholder="Kasallik yoki shikoyatni kiriting..." required>
        <button type="submit">Izlash</button>
    </form>

    <?php
    if (isset($_GET['kasallik'])) {
        $kasallik = mysqli_real_escape_string($conn, $_GET['kasallik']);

        // ✅ To‘g‘ri SQL so‘rov: tavsiya endi shikoyatlar_dorilar jadvalidan olinadi
        $sql = "
            SELECT 
                d.dorilar_nomi, 
                d.dori_vazifasi, 
                d.nojoja_tasiri, 
                d.tavsiya_qilingan_dozasi,
                sd.tavsiya
            FROM shikoyatlar_dorilar sd
            JOIN dorilar d ON sd.dori_id = d.id
            JOIN shikoyatlar s ON sd.shikoyat_id = s.id
            WHERE s.shikoyat_nomi LIKE '%$kasallik%'
               OR sd.shifokor_tashxisi LIKE '%$kasallik%'
               OR d.dorilar_nomi LIKE '%$kasallik%'
        ";

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            echo "<p style='color:red;'>SQL xato: " . mysqli_error($conn) . "</p>";
        } elseif (mysqli_num_rows($result) > 0) {
            echo "<h2>Natijalar:</h2><div class='results'>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "
                <div class='card'>
                    <h3>" . htmlspecialchars($row['dorilar_nomi']) . "</h3>
                    <p><b>Vazifasi:</b> " . htmlspecialchars($row['dori_vazifasi']) . "</p>
                    <p><b>Nojo‘ya ta’siri:</b> " . htmlspecialchars($row['nojoja_tasiri']) . "</p>
                    <p><b>Dozasi:</b> " . htmlspecialchars($row['tavsiya_qilingan_dozasi']) . "</p>
                    <hr>
                    <p><b>Tavsiyasi:</b> " . (!empty($row['tavsiya']) ? htmlspecialchars($row['tavsiya']) : "Shifokor tavsiyasi mavjud emas.") . "</p>
                </div>
                ";
            }
            echo "</div>";
        } else {
            echo "<p class='not-found'>Hech qanday mos dori topilmadi 😔</p>";
        }
    }
    ?>
</div>
</body>
</html>
