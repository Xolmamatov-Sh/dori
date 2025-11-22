<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

// 🔹 Dori o‘chirish
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM dorilar WHERE id = $id");
    $xabar = "🗑 Dori muvaffaqiyatli o‘chirildi!";
}

// 🔹 Yangi dori qo‘shish
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dori_nomi = mysqli_real_escape_string($conn, $_POST['dori_nomi']);
    $dori_vazifasi = mysqli_real_escape_string($conn, $_POST['dori_vazifasi']);
    $nojoja_tasiri = mysqli_real_escape_string($conn, $_POST['nojoja_tasiri']);
    $tavsiya_dozasi = mysqli_real_escape_string($conn, $_POST['tavsiya_dozasi']);

    $sql = "INSERT INTO dorilar (dorilar_nomi, dori_vazifasi, nojoja_tasiri, tavsiya_qilingan_dozasi)
            VALUES ('$dori_nomi', '$dori_vazifasi', '$nojoja_tasiri', '$tavsiya_dozasi')";
    if (mysqli_query($conn, $sql)) {
        $xabar = "✅ Dori muvaffaqiyatli qo‘shildi!";
    } else {
        $xabar = "❌ Xatolik: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Admin panel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>🩺 Admin panel</h1>
    <a href="logout.php" class="logout-btn">Chiqish</a>

    <?php if (!empty($xabar)) echo "<p class='msg'>$xabar</p>"; ?>

    <form method="POST" class="add-form">
        <h2>➕ Yangi dori qo‘shish</h2>
        <input type="text" name="dori_nomi" placeholder="Dori nomi" required><br>
        <textarea name="dori_vazifasi" placeholder="Dori vazifasi" required></textarea><br>
        <textarea name="nojoja_tasiri" placeholder="Nojo‘ya ta’siri"></textarea><br>
        <input type="text" name="tavsiya_dozasi" placeholder="Tavsiya qilingan doza"><br>
        <button type="submit">Qo‘shish</button>
    </form>

    <hr>
    <h2>📋 Dorilar ro‘yxati</h2>
    <div class="results">
    <?php
    $res = mysqli_query($conn, "SELECT * FROM dorilar ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($res)) {
        echo "
        <div class='card'>
            <h3>" . htmlspecialchars($row['dorilar_nomi']) . "</h3>
            <p><b>Vazifasi:</b> " . htmlspecialchars($row['dori_vazifasi']) . "</p>
            <p><b>Nojo‘ya ta’siri:</b> " . htmlspecialchars($row['nojoja_tasiri']) . "</p>
            <p><b>Doza:</b> " . htmlspecialchars($row['tavsiya_qilingan_dozasi']) . "</p>
            <a href='admin.php?delete=" . $row['id'] . "' class='del-btn' onclick='return confirm(\"Ushbu dorini o‘chirishni xohlaysizmi?\")'>🗑 O‘chirish</a>
        </div>
        ";
    }
    ?>
    </div>
</div>
</body>
</html>
