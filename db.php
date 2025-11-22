<?php
$servername = "db"; // bu yerda 'db' — docker-compose ichidagi xizmat nomi
$username = "root";
$password = "12345";
$dbname = "ekspert_tizimi_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Ma'lumotlar bazasiga ulanishda xato: " . mysqli_connect_error());
}

?>
