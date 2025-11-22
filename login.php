<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $parol = $_POST['parol'];

    if ($login == 'admin' && $parol == '12345') {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $xabar = "❌ Login yoki parol noto‘g‘ri!";
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Admin tizimga kirish</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>🔐 Admin tizimga kirish</h1>
    <form method="POST">
        <input type="text" name="login" placeholder="Login" required><br>
        <input type="password" name="parol" placeholder="Parol" required><br>
        <button type="submit">Kirish</button>
    </form>
    <?php if (!empty($xabar)) echo "<p style='color:red;'>$xabar</p>"; ?>
</div>
</body>
</html>
